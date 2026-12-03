<!-- Сделайте так, чтобы после отправки формы на странице результата сравнивался пароль из переменной и пароль из формы. 
После сравнения сообщите пользователю, правильный он ввел пароль или нет.

С помощью формы спросите у пользователя год. После отправки определите, этот год високосный или нет .Высокосный год это год который делится на 4 и на 400 но не делится на 100-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- <form action="practic1.php" method="POST">
        <input type="text" name="password" placeholder="Введите пароль">
    </form> -->
    <form action="practic1.php" method="POST">
        <input type="text" name="year" placeholder="Введите год"><br>
        <input type="submit">
    </form>
</body>
</html>
<?php
echo 'Год ' .$_POST['year'];
// echo 'Ваш пароль ' .$_POST['password']. "<br>";
?>
