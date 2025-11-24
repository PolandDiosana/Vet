<?php
require_once '../config.php';

$row = null;
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM Veterinarian WHERE vetID=$id");
    $row = $result->fetch_assoc();
} else {
    header("location: index.php");
}

if($_POST){
    $id = intval($_POST['id']);
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $special = mysqli_real_escape_string($conn, $_POST['special']);
    
    $conn->query("UPDATE Veterinarian SET vetFName='$fname', vetLName='$lname', vetAddress='$address', vetSpecial='$special' WHERE vetID=$id");
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Veterinarian</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <h2>Edit Veterinarian</h2>
        <?php if($row): ?>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $row['vetID']; ?>">
            <p>
                <label>First Name</label>
                <input type="text" class="w3-input" style="width: 50%" name="fname" value="<?php echo htmlspecialchars($row['vetFName']); ?>" required>
            </p>
            <p>
                <label>Last Name</label>
                <input type="text" class="w3-input" style="width: 50%" name="lname" value="<?php echo htmlspecialchars($row['vetLName']); ?>" required>
            </p>
            <p>
                <label>Address</label>
                <input type="text" class="w3-input" style="width: 50%" name="address" value="<?php echo htmlspecialchars($row['vetAddress']); ?>">
            </p>
            <p>
                <label>Specialization</label>
                <input type="text" class="w3-input" style="width: 50%" name="special" value="<?php echo htmlspecialchars($row['vetSpecial']); ?>">
            </p>
            <button type="submit" class="w3-btn w3-green">Save</button>
            <a href="index.php" class="w3-btn w3-red">Cancel</a>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
