<?php
require_once '../config.php';

if(!tableExists($conn, "PetOwner")){
    die("<h2 style='color:red; padding:20px;'>⚠️ Database tables not created yet!</h2>
         <p style='padding:20px; font-size:18px;'>
         Please run: <a href='../QUICK_FIX.php' style='color:blue; font-size:20px;'>http://localhost/sanchez/QUICK_FIX.php</a>
         </p>
         <p style='padding:20px;'>This will create all required tables.</p>");
}

if($_POST){
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $conn->query("INSERT INTO PetOwner (petOwnerFName, petOwnerLName, petOwnerBDate, petOwnerTelNo) VALUES ('$fname','$lname','$date','$phone')");
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Pet Owner</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <h2>Add Pet Owner</h2>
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
                <label>Date of Birth</label>
                <input type="date" class="w3-input" style="width: 50%" name="date">
            </p>
            <p>
                <label>Phone</label>
                <input type="text" class="w3-input" style="width: 50%" name="phone">
            </p>
            <button type="submit" class="w3-btn w3-green">Save</button>
            <a href="index.php" class="w3-btn w3-red">Cancel</a>
        </form>
    </div>
</body>
</html>
