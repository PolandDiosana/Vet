<?php
$conn = new mysqli("127.0.0.1", "root", "", "clinic", 3306);
if($conn->connect_error) die("Database Error: " . $conn->connect_error);

// Simple function to check if table exists
function tableExists($conn, $table){
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    return $result && $result->num_rows > 0;
}
?>
