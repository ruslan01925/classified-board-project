<?php
include("../modules/link.php");

$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$category = $_POST['category'];
$id_profile = $_COOKIE['id_profile'];

$images = $_FILES['images']['name'];
$path = "../images/";
copy($_FILES['images']['tmp_name'], $path . $images);

 mysqli_query($link, "INSERT INTO posts (name, description, price, category, images, id_profile) VALUES ('$name', '$description', $price, '$category', '$images', '$id_profile')")or die(mysqli_error($link));
 header('Location:../../pages/profile.php');
?>
