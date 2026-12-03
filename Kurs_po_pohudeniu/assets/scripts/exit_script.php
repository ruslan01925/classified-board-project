<?
include("../modules/link.php");
$id_profile = $_COOKIE['id_profile'];
setcookie('id_profile', $id_profile, time(), "/");
header('Location:../../index.php');
?>