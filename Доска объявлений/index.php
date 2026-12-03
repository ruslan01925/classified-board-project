<?php
include("assets/modules/link.php");
$result = mysqli_query($link, "SELECT * FROM posts ");
for ($posts = []; $row = mysqli_fetch_assoc($result); $posts[] = $row);

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Доска объявлений</title>
    <link rel="stylesheet" href="assets/styles/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="header">
        <h1>Доска объявлений</h1> 
        <? if (isset($_COOKIE['id_profile'])) {
            echo '<a href="pages/profile.php">Профиль</a>';
         } else {
            echo '<a href="pages/autorization.php">авторизоваться</a>';
         }?>
    </div>
    <div class="main">
        <? for ($i = 0; $i < count($posts); $i++) { ?>
            <div class="block">
                <img src="assets/images/<? echo $posts[$i]['images'] ?>" alt="">
                <h2><? echo $posts[$i]['name'] ?></h2>
                <p class="description"><? echo $posts[$i]['description'] ?></p>
                <p class="price"><? echo $posts[$i]['price'] ?></p>
                <a href="pages/product.php?id=<? echo $posts[$i]['id'] ?>">Подробнее</a>
            </div>
        <? } ?>
    </div>
</body>

</html>