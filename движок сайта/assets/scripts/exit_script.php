<?
include("link.php");
setcookie('id_profile', $id_profile, time(), "/");
header("Location:../../index.php");
?>