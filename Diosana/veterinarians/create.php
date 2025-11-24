<?php
require_once '../config.php';

if($_POST){
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $special = mysqli_real_escape_string($conn, $_POST['special']);
    
    $conn->query("INSERT INTO Veterinarian (vetFName, vetLName, vetAddress, vetSpecial) VALUES ('$fname','$lname','$address','$special')");
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Veterinarian</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <h2>Add Veterinarian</h2>
        <form method="post">
            <p>
                <label>First Name</label>
                <input type="text" class="w3-input" style="width: 50%" name="fname" required>
            </p>
            <p>
                <label>Last Name</label>
                <input type="text" class="w3-input" style="width: 50%" name="lname" required>
            </p>
            <p>
                <label>Address</label>
                <input type="text" class="w3-input" style="width: 50%" name="address">
            </p>
            <p>
                <label>Specialization</label>
                <input type="text" class="w3-input" style="width: 50%" name="special">
            </p>
            <button type="submit" class="w3-btn w3-green">Save</button>
            <a href="index.php" class="w3-btn w3-red">Cancel</a>
        </form>
    </div>
</body>
</html>
