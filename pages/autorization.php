<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="../assets/scripts/autorization_script.php" method="POST">
        <input type="text" name="email" placeholder="Логин">
        <input type="password" name="password" placeholder="Пароль">
        <button type="submit">Войти</button>
        <a href="add_profile.php">Регистрация</a>
    </form>
    <?
    if (isset($_SESSION['error']) and $_SESSION['error'] != '') {
        echo $_SESSION['error'];
    }
    $_SESSION['error'] = NULL;
    ?>
</body>
</html>