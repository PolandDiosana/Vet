<!DOCTYPE html>
<html>
<head>
    <title>Database Setup</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <style>
        body { padding: 30px; background: #f0f0f0; }
        .box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto; }
        .success { color: green; font-size: 20px; font-weight: bold; }
        .error { color: red; font-size: 18px; }
    </style>
</head>
<body>
    <div class="box">
        <h1 style="color: blue;">🗄️ Database Setup</h1>
        
<?php
// Quick fix - Run this ONCE to create all tables
// URL: http://localhost/sanchez/QUICK_FIX.php

$conn = new mysqli("127.0.0.1", "root", "", "", 3307);

if($conn->connect_error){
    die("<div class='error'>
            <h2>❌ Connection Error!</h2>
            <p>" . $conn->connect_error . "</p>
            <p><strong>Check if MySQL is running on port 3307</strong></p>
            <p>In XAMPP Control Panel, make sure MySQL is started.</p>
         </div></div></body></html>");
}

echo "<h2>Creating Database and Tables...</h2>";
echo "<div style='background: #e8f5e9; padding: 15px; margin: 10px 0; border-left: 4px solid green;'>";

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS clinic");
$conn->select_db("clinic");
echo "✓ Database 'clinic' created<br>";

$conn->query("SET FOREIGN_KEY_CHECKS=0");

// Create all tables
$tables = [
    "PetOwner" => "CREATE TABLE IF NOT EXISTS PetOwner (
        petOwnerID INT AUTO_INCREMENT PRIMARY KEY,
        petOwnerFName VARCHAR(100) NOT NULL,
        petOwnerLName VARCHAR(100) NOT NULL,
        petOwnerBDate DATE,
        petOwnerTelNo VARCHAR(20)
    )",
    
    "Veterinarian" => "CREATE TABLE IF NOT EXISTS Veterinarian (
        vetID INT AUTO_INCREMENT PRIMARY KEY,
        vetFName VARCHAR(100) NOT NULL,
        vetLName VARCHAR(100) NOT NULL,
        vetAddress VARCHAR(255),
        vetSpecial VARCHAR(100)
    )",
    
    "Pet" => "CREATE TABLE IF NOT EXISTS Pet (
        petID INT AUTO_INCREMENT PRIMARY KEY,
        petName VARCHAR(100) NOT NULL,
        petType VARCHAR(50),
        petBreed VARCHAR(100),
        petBDate DATE,
        petOwnerID INT,
        FOREIGN KEY (petOwnerID) REFERENCES PetOwner(petOwnerID) ON DELETE CASCADE
    )",
    
    "consultation" => "CREATE TABLE IF NOT EXISTS consultation (
        consultID INT AUTO_INCREMENT PRIMARY KEY,
        petID INT,
        vetID INT,
        consultDate DATE,
        diagnoses TEXT,
        prescription TEXT,
        FOREIGN KEY (petID) REFERENCES Pet(petID) ON DELETE CASCADE,
        FOREIGN KEY (vetID) REFERENCES Veterinarian(vetID) ON DELETE CASCADE
    )"
];

foreach($tables as $name => $sql){
    if($conn->query($sql)){
        echo "✅ Table <strong>'$name'</strong> created successfully<br>";
    } else {
        echo "❌ Error creating '$name': " . $conn->error . "<br>";
    }
}

$conn->query("SET FOREIGN_KEY_CHECKS=1");

echo "</div>";
echo "<br><div style='background: #c8e6c9; padding: 20px; border-radius: 5px; text-align: center;'>";
echo "<h2 class='success'>✅ All Done! Database is ready.</h2>";
echo "<p style='font-size: 16px;'>You can now use the application.</p>";
echo "<a href='index.php' class='w3-btn w3-green' style='font-size:18px; padding:15px 30px; margin-top:15px;'>→ Go to Home Page</a>";
echo "</div>";
?>
    </div>
</body>
</html>

