<?
include('../modules/link.php');
$nickname = $_GET['nickname'];
$phone = $_GET['phone'];
$email = $_GET['email'];
$password = $_GET['password'];
$check_password = $_GET['check_password'];
if ($password == $check_password) {
    mysqli_query($link, "INSERT INTO profiles (nickname, phone, email, password) VALUES ('$nickname', $phone, '$email', '$password')");
    header("Location:../../pages/autorization.php");
} else {
    $_SESSION['error'] = 'Пароли не совпадают';
    header("Location:../../pages/add_profile.php");
}
exit;
?>