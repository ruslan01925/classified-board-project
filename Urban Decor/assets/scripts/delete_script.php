<?
include("../modules/link.php");
$id_profile = $_COOKIE['id_profile'];
$id_product = $_POST['id_product'];
$count_del= $_POST['count_del'];
$result = mysqli_query($link, "SELECT * FROM cart WHERE id_profile=$id_profile and id_product=$id_product") or die(mysqli_error($link));
  for ($arr = []; $row = mysqli_fetch_assoc($result); $arr[] = $row);
  for ($i=0; $i < $count_del; $i++) { 
    $id_product_del = $arr[$i]['id'];
    mysqli_query($link, "DELETE FROM cart WHERE id = $id_product_del") or die(mysqli_error($link));
    header('Location:../../pages/cart.php');
  }
    
?>