<!DOCTYPE html>
<html>
<head>
    <title>Pet Owners</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>
<body>
    <div class="w3-container w3-blue w3-padding">
        <a href="../index.php">← Back</a>
        <h2>Pet Owners</h2>
        <a href="create.php">+ Add New</a>
        
        <table class="w3-table w3-bordered">
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Date of Birth</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>
            <?php
            require_once '../config.php';
            if(!tableExists($conn, "PetOwner")){
                echo "<tr><td colspan='6' style='color:red; padding:20px; text-align:center;'>
                    <h3>⚠️ Database tables not created yet!</h3>
                    <p>Please run: <a href='../QUICK_FIX.php' style='font-size:18px;'>QUICK_FIX.php</a></p>
                    </td></tr>";
            } else {
                $result = $conn->query("SELECT * FROM PetOwner");
                if($result){
                    while($row = $result->fetch_assoc()){
                        echo "<tr>
                            <td>$row[petOwnerID]</td>
                            <td>$row[petOwnerFName]</td>
                            <td>$row[petOwnerLName]</td>
                            <td>$row[petOwnerBDate]</td>
                            <td>$row[petOwnerTelNo]</td>
                            <td>
                                <a href='edit.php?id=$row[petOwnerID]'>Edit</a> | 
                                <a href='delete.php?id=$row[petOwnerID]'>Delete</a>
                            </td>
                        </tr>";
                    }
                }
            }
            ?>
        </table>
    </div>
</body>
</html>
