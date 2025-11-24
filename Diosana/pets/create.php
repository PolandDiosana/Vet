<?php
require_once '../config.php';

$error = "";
$success = "";

if($_POST){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $breed = mysqli_real_escape_string($conn, $_POST['breed']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $ownerID = intval($_POST['ownerID']);
    
    // Check if owner exists
    $check = $conn->query("SELECT petOwnerID FROM PetOwner WHERE petOwnerID=$ownerID");
    if($check->num_rows == 0){
        $error = "⚠️ Error: Owner ID $ownerID does not exist! Please select a valid owner.";
    } else {
        $result = $conn->query("INSERT INTO Pet (petName, petType, petBreed, petBDate, petOwnerID) VALUES ('$name','$type','$breed','$date','$ownerID')");
        if($result){
            header("location: index.php");
        } else {
            $error = "⚠️ Error: " . $conn->error;
        }
    }
}

// Get all owners for dropdown
$owners = [];
if(tableExists($conn, "PetOwner")){
    $result = $conn->query("SELECT petOwnerID, petOwnerFName, petOwnerLName FROM PetOwner ORDER BY petOwnerFName");
    while($row = $result->fetch_assoc()){
        $owners[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Pet</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <h2>Add Pet</h2>
        
        <?php if($error): ?>
            <div style="background: #ffcdd2; padding: 15px; margin: 15px 0; border-left: 4px solid red;">
                <strong><?php echo $error; ?></strong>
            </div>
        <?php endif; ?>
        
        <?php if(empty($owners)): ?>
            <div style="background: #fff3cd; padding: 15px; margin: 15px 0; border-left: 4px solid orange;">
                <strong>⚠️ No owners found!</strong> 
                <p>Please <a href="../petowners/create.php">create a pet owner</a> first.</p>
            </div>
        <?php else: ?>
        <form method="post">
            <p>
                <label>Pet Name *</label>
                <input type="text" class="w3-input" style="width: 50%" name="name" required>
            </p>
            <p>
                <label>Type</label>
                <input type="text" class="w3-input" style="width: 50%" name="type" placeholder="e.g., Dog, Cat">
            </p>
            <p>
                <label>Breed</label>
                <input type="text" class="w3-input" style="width: 50%" name="breed">
            </p>
            <p>
                <label>Date of Birth</label>
                <input type="date" class="w3-input" style="width: 50%" name="date">
            </p>
            <p>
                <label>Owner *</label>
                <select class="w3-input" style="width: 50%" name="ownerID" required>
                    <option value="">-- Select Owner --</option>
                    <?php foreach($owners as $owner): ?>
                        <option value="<?php echo $owner['petOwnerID']; ?>">
                            ID <?php echo $owner['petOwnerID']; ?> - <?php echo htmlspecialchars($owner['petOwnerFName'] . ' ' . $owner['petOwnerLName']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <button type="submit" class="w3-btn w3-green">Save</button>
            <a href="index.php" class="w3-btn w3-red">Cancel</a>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
