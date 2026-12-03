<?php
include("../modules/link.php");
 $name = $_POST['name'];
 $description = $_POST['description'];
 $price = $_POST['price'];
 $material = $_POST['material'];
 $size = $_POST['size'];
 $images = $_POST['images'];
 mysqli_query($link, "INSERT INTO grobs (name, description, price, material, size, images) VALUES ('$name', '$description', $price, '$material', '$size', '$images')");
 header("Location:../pages/grobs.php");
?>