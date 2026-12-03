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
     <form action="../assets/scripts/add_profile_script.php" method="POST">
        <input type="text" name="name" placeholder="Имя">
        <input type="text" name="age" placeholder="Возраст">
        <input type="text" name="phone" placeholder="Телефон">
        <input type="email" name="login" placeholder="Email">
        <input type="password" name="password" placeholder="Пароль">
        <input type="password" name="check_password" placeholder="Повторите пароль">
        <input type="submit" value="Добавить">
     </form>
     <?php
     if (isset($_SESSION['error']) and $_SESSION['error'] != '') {
        echo $_SESSION['error'];
     }
     $_SESSION['error'] = NULL;
     ?>
     <a href="autorization.php">авторизоваться</a>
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

    input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }

    a {
        color: #2196F3;
        text-decoration: none;
        font-size: 16px;
        margin-top: 15px;
    }

    a:hover {
        text-decoration: underline;
    }

    /* Стиль для сообщения об ошибке */
    .error {
        color: #ff3333;
        margin: 10px 0;
        text-align: center;
    }
</style>