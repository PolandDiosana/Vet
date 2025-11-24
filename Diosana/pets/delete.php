<?php
require_once '../config.php';
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM Pet WHERE petID=$id");
}
header("location: index.php");
?>
