<?
  include("link.php");
  var_export($_POST);
   $name = $_POST['name'];
   $age = $_POST['age'];
   $phone = $_POST['phone'];
   $salary = $_POST['salary'];
   $email = $_POST['email'];
   $password= $_POST['password'];
   $id = $_POST['id'];
  mysqli_query($link, "UPDATE workers SET name = '$name', age = $age, phone = '$phone', salary = $salary, email = '$email', password = '$password'  WHERE id = $id");
  header('Location:../pages/index.php');
?>