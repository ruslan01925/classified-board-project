<?php
session_start();
setcookie('test_cookie', '', time() , "/");
 var_export($_SESSION);
echo $_SESSION['test']; // вывод одного элемента 
var_export($_COOKIE['test_cookie']);
?>