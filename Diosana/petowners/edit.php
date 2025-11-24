<?php
require_once '../config.php';

$row = null;
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM PetOwner WHERE petOwnerID=$id");
    $row = $result->fetch_assoc();
} else {
    header("location: index.php");
}

if($_POST){
    $id = intval($_POST['id']);
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $conn->query("UPDATE PetOwner SET petOwnerFName='$fname', petOwnerLName='$lname', petOwnerBDate='$date', petOwnerTelNo='$phone' WHERE petOwnerID=$id");
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pet Owner</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <h2>Edit Pet Owner</h2>
        <?php if($row): ?>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $row['petOwnerID']; ?>">
            <p>
                <label>First Name</label>
                <input type="text" class="w3-input" style="width: 50%" name="fname" value="<?php echo htmlspecialchars($row['petOwnerFName']); ?>" required>
            </p>
            <p>
                <label>Last Name</label>
                <input type="text" class="w3-input" style="width: 50%" name="lname" value="<?php echo htmlspecialchars($row['petOwnerLName']); ?>" required>
            </p>
            <p>
                <label>Date of Birth</label>
                <input type="date" class="w3-input" style="width: 50%" name="date" value="<?php echo $row['petOwnerBDate']; ?>">
            </p>
            <p>
                <label>Phone</label>
                <input type="text" class="w3-input" style="width: 50%" name="phone" value="<?php echo htmlspecialchars($row['petOwnerTelNo']); ?>">
            </p>
            <button type="submit" class="w3-btn w3-green">Save</button>
            <a href="index.php" class="w3-btn w3-red">Cancel</a>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
