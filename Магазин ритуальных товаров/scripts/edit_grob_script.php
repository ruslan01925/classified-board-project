 <?
 include("../modules/link.php");
 $id = $_POST['id'];
 $name = $_POST['name'];
 $description = $_POST['description'];
 $price = $_POST['price'];
 $material = $_POST['material'];
 $size = $_POST['size'];
 $images = $_POST['images'];
 mysqli_query($link, "UPDATE grobs SET name = '$name', description = '$description', price = '$price', material = '$material', size = '$size', images = '$images' WHERE id = $id") or die(mysqli_error($link));
 header("Location: ../pages/grobs.php");
 ?>