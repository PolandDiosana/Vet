<!DOCTYPE html>
<html>
<head>
    <title>Veterinarians</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <a href="../index.php">← Back</a>
        <h2>Veterinarians</h2>
        <a href="create.php">+ Add New</a>
        
        <table class="w3-table w3-bordered">
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Address</th>
                <th>Specialization</th>
                <th>Action</th>
            </tr>
            <?php
            require_once '../config.php';
            $result = $conn->query("SELECT * FROM Veterinarian");
            if($result){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                        <td>$row[vetID]</td>
                        <td>$row[vetFName]</td>
                        <td>$row[vetLName]</td>
                        <td>$row[vetAddress]</td>
                        <td>$row[vetSpecial]</td>
                        <td>
                            <a href='edit.php?id=$row[vetID]'>Edit</a> | 
                            <a href='delete.php?id=$row[vetID]'>Delete</a>
                        </td>
                    </tr>";
                }
            }
            ?>
        </table>
    </div>
</body>
</html>
