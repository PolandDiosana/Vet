<?php
require_once '../config.php';
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM consultation WHERE consultID=$id");
}
header("location: index.php");
?>
