<?php
// Database setup script
// Run this file once to create the database and tables

$servername = "127.0.0.1";
$username = "root";
$password = "";
$port = 3307;

// Create connection to MySQL server (without selecting database)
$connection = new mysqli($servername, $username, $password, "", $port);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS clinic";
if ($connection->query($sql) === TRUE) {
    echo "Database 'clinic' created successfully<br>";
} else {
    echo "Error creating database: " . $connection->error . "<br>";
}

// Select database
$connection->select_db("clinic");

// Disable foreign key checks temporarily
$connection->query("SET FOREIGN_KEY_CHECKS=0");

// Create PetOwner table
$sql = "CREATE TABLE IF NOT EXISTS PetOwner (
    petOwnerID INT AUTO_INCREMENT PRIMARY KEY,
    petOwnerFName VARCHAR(100) NOT NULL,
    petOwnerLName VARCHAR(100) NOT NULL,
    petOwnerBDate DATE,
    petOwnerTelNo VARCHAR(20)
)";

if ($connection->query($sql) === TRUE) {
    echo "Table 'PetOwner' created successfully<br>";
} else {
    echo "Error creating table PetOwner: " . $connection->error . "<br>";
}

// Create Veterinarian table
$sql = "CREATE TABLE IF NOT EXISTS Veterinarian (
    vetID INT AUTO_INCREMENT PRIMARY KEY,
    vetFName VARCHAR(100) NOT NULL,
    vetLName VARCHAR(100) NOT NULL,
    vetAddress VARCHAR(255),
    vetSpecial VARCHAR(100)
)";

if ($connection->query($sql) === TRUE) {
    echo "Table 'Veterinarian' created successfully<br>";
} else {
    echo "Error creating table Veterinarian: " . $connection->error . "<br>";
}

// Create Pet table
$sql = "CREATE TABLE IF NOT EXISTS Pet (
    petID INT AUTO_INCREMENT PRIMARY KEY,
    petName VARCHAR(100) NOT NULL,
    petType VARCHAR(50),
    petBreed VARCHAR(100),
    petBDate DATE,
    petOwnerID INT,
    FOREIGN KEY (petOwnerID) REFERENCES PetOwner(petOwnerID) ON DELETE CASCADE
)";

if ($connection->query($sql) === TRUE) {
    echo "Table 'Pet' created successfully<br>";
} else {
    echo "Error creating table Pet: " . $connection->error . "<br>";
}

// Create Consultation table
$sql = "CREATE TABLE IF NOT EXISTS consultation (
    consultID INT AUTO_INCREMENT PRIMARY KEY,
    petID INT,
    vetID INT,
    consultDate DATE,
    diagnoses TEXT,
    prescription TEXT,
    FOREIGN KEY (petID) REFERENCES Pet(petID) ON DELETE CASCADE,
    FOREIGN KEY (vetID) REFERENCES Veterinarian(vetID) ON DELETE CASCADE
)";

if ($connection->query($sql) === TRUE) {
    echo "Table 'consultation' created successfully<br>";
} else {
    echo "Error creating table consultation: " . $connection->error . "<br>";
}

// Re-enable foreign key checks
$connection->query("SET FOREIGN_KEY_CHECKS=1");

$connection->close();
echo "<br><strong>Database setup completed!</strong><br>";
echo "<a href='index.php'>Go to Home</a>";
?>

