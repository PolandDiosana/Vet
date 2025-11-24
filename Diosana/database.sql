-- Create database
CREATE DATABASE IF NOT EXISTS clinic;
USE clinic;

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS=0;

-- Create PetOwner table
CREATE TABLE IF NOT EXISTS PetOwner (
    petOwnerID INT AUTO_INCREMENT PRIMARY KEY,
    petOwnerFName VARCHAR(100) NOT NULL,
    petOwnerLName VARCHAR(100) NOT NULL,
    petOwnerBDate DATE,
    petOwnerTelNo VARCHAR(20)
);

-- Create Veterinarian table
CREATE TABLE IF NOT EXISTS Veterinarian (
    vetID INT AUTO_INCREMENT PRIMARY KEY,
    vetFName VARCHAR(100) NOT NULL,
    vetLName VARCHAR(100) NOT NULL,
    vetAddress VARCHAR(255),
    vetSpecial VARCHAR(100)
);

-- Create Pet table
CREATE TABLE IF NOT EXISTS Pet (
    petID INT AUTO_INCREMENT PRIMARY KEY,
    petName VARCHAR(100) NOT NULL,
    petType VARCHAR(50),
    petBreed VARCHAR(100),
    petBDate DATE,
    petOwnerID INT,
    FOREIGN KEY (petOwnerID) REFERENCES PetOwner(petOwnerID) ON DELETE CASCADE
);

-- Create consultation table
CREATE TABLE IF NOT EXISTS consultation (
    consultID INT AUTO_INCREMENT PRIMARY KEY,
    petID INT,
    vetID INT,
    consultDate DATE,
    diagnoses TEXT,
    prescription TEXT,
    FOREIGN KEY (petID) REFERENCES Pet(petID) ON DELETE CASCADE,
    FOREIGN KEY (vetID) REFERENCES Veterinarian(vetID) ON DELETE CASCADE
);

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS=1;

