<?php
session_start();
include("../modules/link.php");
$result = mysqli_query($link, "SELECT * FROM profiles") or die(mysqli_error($link));
for ($arr_profile = []; $row = mysqli_fetch_assoc($result); $arr_profile[] = $row);
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$password = $_POST['password'];
$password_confirm = $_POST['password_confirm'];
$gender = $_POST['gender'];
$birthday = $_POST['birthday'];
if (isset($_POST['height']) or $_POST['height'] != '') {
    $height = $_POST['height'];
}
else {
    $height = 0;
}
if (isset($_POST['weight']) or $_POST['weight'] != '') {
    $weight = $_POST['weight'];
}
else {
    $weight = 0;
}
if (isset($_POST['talia']) or $_POST['talia'] != '') {
    $talia = $_POST['talia'];
}
else {
    $talia = 0;
}
if (isset($_POST['bedro']) or $_POST['bedro'] != '') {
    $bedro = $_POST['bedro'];
}
else {
    $bedro = 0;
}
if (isset($_POST['taz']) or $_POST['taz'] != '') {
    $taz = $_POST['taz'];
}
else {
    $taz = 0;
}
if (isset($_POST['current_weight']) or $_POST['current_weight'] != '') {
    $current_weight = $_POST['current_weight'];
}
else {
    $current_weight = 0;
}
$flag = 0;
for ($i=0; $i < count($arr_profile); $i++) { 
    if ($arr_profile[$i]['email'] == $email) {
        $flag = 1;
        break;
    }
}
if ($password != $password_confirm) {
    $_SESSION['error'] = 'Пароли не совпадают';
    header("Location:../../pages/add_profile.php");
}
else if(mb_strlen($password) < 8){
    $_SESSION['error'] = 'Пароль дложен содержать более 8 символов';
    header("Location:../../pages/add_profile.php");
}
else if($flag == 1){
    $_SESSION['error'] = 'Пользоваткль с таким email уже существует';
    header("Location:../../pages/add_profile.php");
}
else {
    mysqli_query($link, "INSERT INTO profiles (name, phone, email, password, gender, birthday, height, weight, talia, bedro, taz, current_weight) VALUES ('$name', '$phone', '$email', '$password', '$gender', '$birthday', '$height', '$weight', '$talia', '$bedro', '$taz', '$current_weight')") or die(mysqli_error($link));
header("Location:../../index.php");
}

?>