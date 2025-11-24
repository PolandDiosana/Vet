<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Veterinary Clinic</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body class="w3-blue">
    <div class="w3-container w3-blue w3-center w3-padding">
        <h2>Veterinary Clinic System</h2>
        
        <?php
        require_once 'config.php';
        if(!tableExists($conn, "PetOwner")){
            echo "<div style='background:yellow; padding:20px; margin:20px; border:3px solid red;'>
                    <h3 style='color:red;'>⚠️ SETUP REQUIRED!</h3>
                    <p style='font-size:18px;'>Database tables not created yet!</p>
                    <p><a href='QUICK_FIX.php' class='w3-btn w3-green' style='font-size:20px; padding:15px;'>
                    → Click here to create tables</a></p>
                  </div>";
        }
        ?>
        
        <div class="w3-padding w3-margin">
            <a class="w3-btn w3-border w3-khaki w3-round-large" style="width: 50%" href="petowners/index.php">Pet Owners</a>
        </div>
        <div class="w3-padding w3-margin">
            <a class="w3-btn w3-border w3-khaki w3-round-large" style="width: 50%" href="veterinarians/index.php">Veterinarians</a>
        </div>
        <div class="w3-padding w3-margin">
            <a class="w3-btn w3-border w3-khaki w3-round-large" style="width: 50%" href="pets/index.php">Pets</a>
        </div>
        <div class="w3-padding w3-margin">
            <a class="w3-btn w3-border w3-khaki w3-round-large" style="width: 50%" href="consultations/index.php">Consultations</a>
        </div>
    </div>
</body>
</html>
