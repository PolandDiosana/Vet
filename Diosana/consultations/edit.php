<?php
require_once '../config.php';

$row = null;
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM consultation WHERE consultID=$id");
    $row = $result->fetch_assoc();
} else {
    header("location: index.php");
}

$error = "";

if($_POST){
    $id = intval($_POST['id']);
    $petID = intval($_POST['petID']);
    $vetID = intval($_POST['vetID']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $diagnoses = mysqli_real_escape_string($conn, $_POST['diagnoses']);
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription']);
    
    // Check if pet exists
    $checkPet = $conn->query("SELECT petID FROM Pet WHERE petID=$petID");
    // Check if vet exists
    $checkVet = $conn->query("SELECT vetID FROM Veterinarian WHERE vetID=$vetID");
    
    if($checkPet->num_rows == 0){
        $error = "⚠️ Error: Pet ID $petID does not exist!";
    } elseif($checkVet->num_rows == 0){
        $error = "⚠️ Error: Vet ID $vetID does not exist!";
    } else {
        $result = $conn->query("UPDATE consultation SET petID='$petID', vetID='$vetID', consultDate='$date', diagnoses='$diagnoses', prescription='$prescription' WHERE consultID=$id");
        if($result){
            header("location: index.php");
        } else {
            $error = "⚠️ Error: " . $conn->error;
        }
    }
}

// Get all pets and vets for dropdowns
$pets = [];
$vets = [];

if(tableExists($conn, "Pet")){
    $result = $conn->query("SELECT petID, petName FROM Pet ORDER BY petName");
    while($p = $result->fetch_assoc()){
        $pets[] = $p;
    }
}

if(tableExists($conn, "Veterinarian")){
    $result = $conn->query("SELECT vetID, vetFName, vetLName FROM Veterinarian ORDER BY vetFName");
    while($v = $result->fetch_assoc()){
        $vets[] = $v;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Consultation</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <h2>Edit Consultation</h2>
        
        <?php if($error): ?>
            <div style="background: #ffcdd2; padding: 15px; margin: 15px 0; border-left: 4px solid red;">
                <strong><?php echo $error; ?></strong>
            </div>
        <?php endif; ?>
        
        <?php if($row): ?>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $row['consultID']; ?>">
            <p>
                <label>Pet *</label>
                <select class="w3-input" style="width: 50%" name="petID" required>
                    <option value="">-- Select Pet --</option>
                    <?php foreach($pets as $pet): ?>
                        <option value="<?php echo $pet['petID']; ?>" <?php echo ($pet['petID'] == $row['petID']) ? 'selected' : ''; ?>>
                            ID <?php echo $pet['petID']; ?> - <?php echo htmlspecialchars($pet['petName']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label>Veterinarian *</label>
                <select class="w3-input" style="width: 50%" name="vetID" required>
                    <option value="">-- Select Veterinarian --</option>
                    <?php foreach($vets as $vet): ?>
                        <option value="<?php echo $vet['vetID']; ?>" <?php echo ($vet['vetID'] == $row['vetID']) ? 'selected' : ''; ?>>
                            ID <?php echo $vet['vetID']; ?> - <?php echo htmlspecialchars($vet['vetFName'] . ' ' . $vet['vetLName']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label>Date</label>
                <input type="date" class="w3-input" style="width: 50%" name="date" value="<?php echo $row['consultDate']; ?>">
            </p>
            <p>
                <label>Diagnoses</label>
                <input type="text" class="w3-input" style="width: 50%" name="diagnoses" value="<?php echo htmlspecialchars($row['diagnoses']); ?>">
            </p>
            <p>
                <label>Prescription</label>
                <input type="text" class="w3-input" style="width: 50%" name="prescription" value="<?php echo htmlspecialchars($row['prescription']); ?>">
            </p>
            <button type="submit" class="w3-btn w3-green">Save</button>
            <a href="index.php" class="w3-btn w3-red">Cancel</a>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
