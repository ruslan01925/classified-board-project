<?php
session_start();
// Создайте форму с полем для имени. Сохраните введенное имя в куки и при последующих посещениях страницы приветствуйте пользователя по имени, извлекая его из куки.
 if (isset($_POST['name']) and $_POST['name'] != '') {
    $name = $_POST['name'];
    setcookie('test_cookie', $name, time() + 1509,"/");
    echo 'Добрый день'.$_COOKIE['test_cookie'];
 }

// Создайте страницу, которая будет считать, сколько раз пользователь посещал её , и выводить это количество.
if (!isset($_SESSION['test']) or $_SESSION['test'] == '') {
    $_SESSION['test'] = 1;
}
else {
    $_SESSION['test'] = $_SESSION['test'] + 1;
}

    var_export($_SESSION);
?>


 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <input type="text" name="name" placeholder="Введите имя" >
        <input type="submit">
    </form>
</body>
</html> 