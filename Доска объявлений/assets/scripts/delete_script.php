<?php
include("../modules/link.php");
$id = $_GET['id_product'];
mysqli_query($link, "DELETE FROM posts WHERE id=$id");
header('Location:../../pages/profile.php');
?>
