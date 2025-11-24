<?php
require_once '../config.php';

$row = null;
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM Pet WHERE petID=$id");
    $row = $result->fetch_assoc();
} else {
    header("location: index.php");
}

$error = "";

if($_POST){
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $breed = mysqli_real_escape_string($conn, $_POST['breed']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $ownerID = intval($_POST['ownerID']);
    
    // Check if owner exists
    $check = $conn->query("SELECT petOwnerID FROM PetOwner WHERE petOwnerID=$ownerID");
    if($check->num_rows == 0){
        $error = "⚠️ Error: Owner ID $ownerID does not exist!";
    } else {
        $result = $conn->query("UPDATE Pet SET petName='$name', petType='$type', petBreed='$breed', petBDate='$date', petOwnerID='$ownerID' WHERE petID=$id");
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
    while($o = $result->fetch_assoc()){
        $owners[] = $o;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pet</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <h2>Edit Pet</h2>
        
        <?php if($error): ?>
            <div style="background: #ffcdd2; padding: 15px; margin: 15px 0; border-left: 4px solid red;">
                <strong><?php echo $error; ?></strong>
            </div>
        <?php endif; ?>
        
        <?php if($row): ?>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $row['petID']; ?>">
            <p>
                <label>Name *</label>
                <input type="text" class="w3-input" style="width: 50%" name="name" value="<?php echo htmlspecialchars($row['petName']); ?>" required>
            </p>
            <p>
                <label>Type</label>
                <input type="text" class="w3-input" style="width: 50%" name="type" value="<?php echo htmlspecialchars($row['petType']); ?>">
            </p>
            <p>
                <label>Breed</label>
                <input type="text" class="w3-input" style="width: 50%" name="breed" value="<?php echo htmlspecialchars($row['petBreed']); ?>">
            </p>
            <p>
                <label>Date of Birth</label>
                <input type="date" class="w3-input" style="width: 50%" name="date" value="<?php echo $row['petBDate']; ?>">
            </p>
            <p>
                <label>Owner *</label>
                <select class="w3-input" style="width: 50%" name="ownerID" required>
                    <option value="">-- Select Owner --</option>
                    <?php foreach($owners as $owner): ?>
                        <option value="<?php echo $owner['petOwnerID']; ?>" <?php echo ($owner['petOwnerID'] == $row['petOwnerID']) ? 'selected' : ''; ?>>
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
