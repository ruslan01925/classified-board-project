<?php
   session_start();
   setcookie('test_cookie', '', time() , "/");
   echo 'Пользователь посетил страницу '.$_SESSION['test'].' раз';
   var_export($_COOKIE['test_cookie']);
?>