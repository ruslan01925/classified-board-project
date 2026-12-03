<?php
session_start();
include("../modules/link.php");

// Получение данных из формы
$name = $_POST['name'];
$age = $_POST['age'];
$phone = $_POST['phone'];
$login = $_POST['login'];
$password = $_POST['password'];
$check_password = $_POST['check_password'];

// Добавление пользователя в БД
if ($password == $check_password) {
    mysqli_query($link, "INSERT INTO profiles (name, age, phone, login, password) VALUES ('$name', $age, '$phone', '$login', '$password')") or die(mysqli_error($link));
    header("Location:../../pages/autorization.php");
} else {
    $_SESSION['error'] = 'Пароли не совпадают';
    header("Location:../../pages/add_profile.php");
}
exit;
?>