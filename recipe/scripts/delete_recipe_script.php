<?php
include("../modules/link.php");
$id = $_GET['id'];
mysqli_query($link, "DELETE FROM food WHERE id = $id");
header('Location:../index.php');
?>