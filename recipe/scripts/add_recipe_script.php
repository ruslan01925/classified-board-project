<?php
session_start();
include ("../modules/link.php");
$name = $_POST['name'];
$ingredient = $_POST['ingredient'];
$instruction = $_POST['instruction'];
$cook_time = $_POST['cook_time'];
mysqli_query($link, "INSERT INTO food (name, ingredient, instruction, cook_time) VALUES ('$name', '$ingredient', '$instruction', '$cook_time')");
header("Location:../index.php");
?>