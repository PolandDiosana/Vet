<!DOCTYPE html>
<html>
<head>
    <title>Consultations</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <a href="../index.php">← Back</a>
        <h2>Consultations</h2>
        <a href="create.php">+ Add New</a>
        
        <table class="w3-table w3-bordered">
            <tr>
                <th>ID</th>
                <th>Pet ID</th>
                <th>Vet ID</th>
                <th>Date</th>
                <th>Diagnoses</th>
                <th>Prescription</th>
                <th>Action</th>
            </tr>
            <?php
            require_once '../config.php';
            $result = $conn->query("SELECT * FROM consultation");
            if($result){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                        <td>$row[consultID]</td>
                        <td>$row[petID]</td>
                        <td>$row[vetID]</td>
                        <td>$row[consultDate]</td>
                        <td>$row[diagnoses]</td>
                        <td>$row[prescription]</td>
                        <td>
                            <a href='edit.php?id=$row[consultID]'>Edit</a> | 
                            <a href='delete.php?id=$row[consultID]'>Delete</a>
                        </td>
                    </tr>";
                }
            }
            ?>
        </table>
    </div>
</body>
</html>
