<?php
require_once '../config.php';
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM PetOwner WHERE petOwnerID=$id");
}
header("location: index.php");
?>
