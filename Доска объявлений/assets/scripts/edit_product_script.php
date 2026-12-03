<?
include("../modules/link.php");
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$category = $_POST['category'];
$id = $_POST['id'];

if ($_FILES['images']['error'] == 0) {
    $images = $_FILES['images']['name'];
    $path = "../images/";
    copy($_FILES['images']['tmp_name'], $path . $images);
    mysqli_query($link, "UPDATE posts SET name = '$name', description = '$description', price = $price, category = '$category', images = '$images' WHERE id = $id");

}
else {
    mysqli_query($link, "UPDATE posts SET name = '$name', description = '$description', price = $price, category = '$category' WHERE id = $id");

}
var_export($_FILES);
header('Location:../../pages/profile.php');

?>
