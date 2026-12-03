<?php
  session_start();
   include("link.php");
  var_export($_POST);
   $name = $_POST['name'];
   $age = $_POST['age'];
   $phone = $_POST['phone'];
   $salary = $_POST['salary'];
   $email = $_POST['email'];
   $password= $_POST['password'];
   $check_password=$_POST['check_password'];
   $access = $_POST['access'];
   if ($password==$check_password) {
    mysqli_query($link, "INSERT INTO workers (name, age, phone, salary, email, password, access) VALUES ('$name', $age, '$phone', $salary, '$email', '$password', $access)");
   }
   else {
    $_SESSION['error']='Пароли не совпадают';
   }
   header('Location:../../index.php');
?>