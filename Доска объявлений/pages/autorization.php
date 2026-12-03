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
        <input type="text" name="login" placeholder="Логин">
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

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }

    form {
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
        margin: 20px 0;
    }

    input {
        width: 100%;
        padding: 12px;
        margin: 8px 0;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-sizing: border-box;
        font-size: 16px;
    }

    button {
        width: 100%;
        padding: 12px;
        margin: 8px 0;
        background-color: #2196F3;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: background-color 0.3s;
    }

    button:hover {
        background-color: #1976D2;
    }

    /* Добавьте заголовок для формы */
    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    /* Стили для ссылки регистрации */
    .register-link {
        text-align: center;
        margin-top: 15px;
    }

    .register-link a {
        color: #2196F3;
        text-decoration: none;
    }

    .register-link a:hover {
        text-decoration: underline;
    }
</style>