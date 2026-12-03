<?php
session_start();
include("../modules/link.php");
$email = $_POST['email'];
$password = $_POST['password'];
$result = mysqli_query($link, "SELECT * FROM profiles");
  for ($profiles = []; $row = mysqli_fetch_assoc($result); $profiles[] = $row);
  $flag = false;
  for ($i=0; $i < count($profiles); $i++) { 
    if ($email == $profiles[$i]['email'] and $password == $profiles[$i]['password']) {
        $flag = true;
        setcookie('id_profile', $profiles[$i]['id'], time()+3600, "/");
        $flag = $profiles[$i]['id'];
        break;
    }
  }
  if ($flag) {
    
    header('Location:../../pages/profile.php');
  }
  else {
    $_SESSION['error'] = 'Неверный логин или пароль';
    header('Location:../../pages/autorization.php');
  }
?>