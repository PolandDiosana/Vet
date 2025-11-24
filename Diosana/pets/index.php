<!DOCTYPE html>
<html>
<head>
    <title>Pets</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <a href="../index.php">← Back</a>
        <h2>Pets</h2>
        <a href="create.php">+ Add New</a>
        
        <table class="w3-table w3-bordered">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Breed</th>
                <th>Date of Birth</th>
                <th>Owner ID</th>
                <th>Action</th>
            </tr>
            <?php
            require_once '../config.php';
            $result = $conn->query("SELECT * FROM Pet");
            if($result){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                        <td>$row[petID]</td>
                        <td>$row[petName]</td>
                        <td>$row[petType]</td>
                        <td>$row[petBreed]</td>
                        <td>$row[petBDate]</td>
                        <td>$row[petOwnerID]</td>
                        <td>
                            <a href='edit.php?id=$row[petID]'>Edit</a> | 
                            <a href='delete.php?id=$row[petID]'>Delete</a>
                        </td>
                    </tr>";
                }
            }
            ?>
        </table>
    </div>
</body>
</html>
