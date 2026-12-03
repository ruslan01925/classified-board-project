<?php
include("../modules/link.php");
$id = $_POST['id'];
$weight = $_POST['weight'];
$talia = $_POST['talia'];
$bedro = $_POST['bedro'];
$taz = $_POST['taz'];


mysqli_query($link, "UPDATE profiles SET current_weight = $weight, talia = $talia, bedro = $bedro, taz = $taz WHERE id = $id");
header("Location:../../pages/profile.php");
?>



