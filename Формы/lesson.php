<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="lesson1.php" method="POST">
        <input type="text" name="name" placeholder="Введите имя">
        <input type="text" name="surname" placeholder="Введите фамилию">
        <input type="text" name="age" placeholder="Введите возраст">
        <input type="submit">
    </form>
</body>
</html>
<?php
  echo 'Ваше имя '.$_POST['name'].' Ваша фамилия '.$_POST['surname'].' Ваш возраст '.$_POST['age'];
?>