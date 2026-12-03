<?
include("link.php");
var_export($_GET);
$id = $_GET['id'];
mysqli_query($link, "DELETE FROM workers WHERE id = $id");
 header('Location:../../index.php');
?>