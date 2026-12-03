<?
include("../assets/modules/link.php");
$id = $_COOKIE['id_profile'];
$result = mysqli_query($link, "SELECT * FROM profiles WHERE id=$id");
for ($profiles= []; $row = mysqli_fetch_assoc($result); $profiles[] = $row);
$result = mysqli_query($link, "SELECT * FROM posts WHERE id_profile=$id");
for ($posts = []; $row = mysqli_fetch_assoc($result); $posts[] = $row);



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="profile-card">
        <h1>Профиль</h1>
        <div class="profile-info">
            <p>Имя: <? echo $profiles[0]['name'] ?></p>
            <p>Телефон: <? echo $profiles[0]['phone'] ?></p>
            <p>Email: <? echo $profiles[0]['login'] ?></p>

        </div>
    </div>
    <div class="my_product">
    <?for ($i=0; $i < count($posts); $i++) {?> 
        
   <div class="block">
    <img src="../assets/images/<? echo $posts[$i]['images'] ?>" alt="">
    <p><? echo $posts[$i]['name'] ?></p>
    <p><? echo $posts[$i]['price'] ?></p>
    <p><? echo $posts[$i]['description'] ?></p>
    <p><? echo $posts[$i]['category'] ?></p>
    <a href="edit_product.php?id_product=<? echo $posts[$i]['id'] ?>">Редактировать</a>
    <a href="../assets/scripts/delete_script.php?id_product=<? echo $posts[$i]['id'] ?>">Удалить</a>
  </div>
  <?}?>
    </div>
    <a href="add_product.php">Добавить объявление</a>
    <a href="../assets/scripts/exit_script.php">Выйти</a>
    <a href="../index.php">На главную</a>
</body>

</html>

<style>
    body {
        font-family: 'Roboto', Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 20px;
        min-height: 100vh;
    }

    /* Стили для карточки профиля */
    .profile-card {
        background-color: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        max-width: 800px;
        margin: 20px auto;
    }

    .profile-card h1 {
        color: #333;
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
    }

    .profile-info p {
        padding: 15px;
        border-bottom: 1px solid #eee;
        margin: 0;
        font-size: 16px;
        color: #555;
    }

    /* Стили для блока с объявлениями */
    .my_product {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        max-width: 1200px;
        margin: 30px auto;
    }

    .block {
        background: white;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .block:hover {
        transform: translateY(-5px);
    }

    .block img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .block p {
        margin: 10px 0;
        color: #333;
    }

    .block p:nth-child(3) {  /* Стиль для цены */
        color: #2ecc71;
        font-weight: bold;
        font-size: 20px;
    }

    /* Стили для кнопок */
    a {
        display: inline-block;
        padding: 12px 25px;
        margin: 10px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    a[href*="add_product"] {
        background-color: #2ecc71;
        color: white;
    }

    a[href*="exit_script"] {
        background-color: #e74c3c;
        color: white;
    }

    a[href*="index"] {
        background-color: #3498db;
        color: white;
    }

    a:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    /* Адаптивность для мобильных устройств */
    @media (max-width: 768px) {
        .my_product {
            grid-template-columns: 1fr;
        }

        .profile-card {
            margin: 10px;
            padding: 20px;
        }

        a {
            display: block;
            margin: 10px auto;
            text-align: center;
            max-width: 200px;
        }
    }

    /* Анимации */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .profile-card, .block {
        animation: fadeIn 0.5s ease-out;
    }
</style>
