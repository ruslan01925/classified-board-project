<?
include('../modules/link.php');
$id_product = $_GET['id'];
$id_profile = $_COOKIE['id_profile'];
mysqli_query($link, "INSERT INTO cart (id_product, id_profile) VALUES ($id_product, $id_profile)") or die(mysqli_error($link));
header("Location:../../index.php");
?> 