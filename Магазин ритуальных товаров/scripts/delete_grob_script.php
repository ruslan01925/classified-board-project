 <?
 include("../modules/link.php");
 $id = $_GET['id'];
 mysqli_query($link, "DELETE FROM grobs WHERE id = $id");
 header("Location: ../pages/grobs.php");
 ?>