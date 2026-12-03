<?php
include("../assets/modules/link.php");
$id = $_GET['id'];
$result = mysqli_query($link, "SELECT * FROM posts WHERE id = $id ");
$post = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><? echo $post['name'] ?></h1>
    <p><? echo $post['description'] ?></p>
    <p><? echo $post['price'] ?></p>
    <img src="../assets/images/<? echo $post['images'] ?>" alt="">  
    <a href="edit_product.php?id=<? echo $post['id'] ?>">Редактировать</a>
</body>
</html>
<style>
    /* Сброс стилей и общие настройки */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Arial', sans-serif;
    }

    body {
        background-color: #f5f5f5;
        padding: 40px;
        max-width: 1200px;
        margin: 0 auto;
        color: #333;
    }

    /* Стили для заголовка */
    h1 {
        font-size: 2.5rem;
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e74c3c;
    }

    /* Стили для изображения */
    img {
        width: 100%;
        max-width: 600px;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin: 20px 0;
        display: block;
    }

    /* Стили для описания */
    p {
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 15px;
        color: #555;
    }

    /* Стили для цены */
    p:nth-of-type(2) {
        font-size: 1.8rem;
        color: #e74c3c;
        font-weight: bold;
        margin: 20px 0;
    }

    /* Стили для кнопки редактирования */
    a {
        display: inline-block;
        padding: 12px 25px;
        background-color: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: all 0.3s ease;
        font-weight: 600;
        margin-top: 20px;
    }

    a:hover {
        background-color: #2980b9;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    /* Медиа-запрос для адаптивности */
    @media (max-width: 768px) {
        body {
            padding: 20px;
        }

        h1 {
            font-size: 2rem;
        }

        p {
            font-size: 1rem;
        }

        p:nth-of-type(2) {
            font-size: 1.5rem;
        }
    }
</style>