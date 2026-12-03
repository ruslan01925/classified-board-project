<?
include("../assets/modules/link.php");
$id = $_GET['id_product'];
$result = mysqli_query($link, "SELECT * FROM posts WHERE id=$id");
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
    <form enctype="multipart/form-data" action="../assets/scripts/edit_product_script.php" method="POST">
        <input type="text" name="name" value="<? echo $posts[0]['name'] ?>" placeholder="Введите название">
        <input type="text" name="description" value="<? echo $posts[0]['description'] ?>" placeholder="Описание">
        <input type="text" name="price" value="<? echo $posts[0]['price'] ?>" placeholder="Введите цену">
        <input type="text" name="category" value="<? echo $posts[0]['category'] ?>" placeholder="Категория">
        <input type="file" name="images" placeholder="Картинка">
        <input type="hidden" name="id" value="<? echo $posts[0]['id'] ?>">
        <input type="submit">
    </form>
</body>

</html>
<style>
    body {
        font-family: 'Roboto', Arial, sans-serif;
        background-color: #f5f5f5;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }

    form {
        background-color: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 600px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        animation: slideIn 0.5s ease-out;
    }

    input {
        width: 100%;
        padding: 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 16px;
        transition: all 0.3s ease;
        outline: none;
    }

    input:focus {
        border-color: #3498db;
        box-shadow: 0 0 10px rgba(52, 152, 219, 0.2);
    }

    input::placeholder {
        color: #999;
    }

    /* Стили для текстовых полей */
    input[type="text"] {
        background-color: #f8f9fa;
    }

    /* Стили для поля загрузки файла */
    input[type="file"] {
        padding: 12px;
        background-color: #f8f9fa;
        cursor: pointer;
    }

    input[type="file"]::-webkit-file-upload-button {
        background-color: #3498db;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-right: 10px;
        transition: background-color 0.3s;
    }

    input[type="file"]::-webkit-file-upload-button:hover {
        background-color: #2980b9;
    }

    /* Стили для кнопки отправки */
    input[type="submit"] {
        background-color: #3498db;
        color: white;
        border: none;
        padding: 15px;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    input[type="submit"]:hover {
        background-color: #2980b9;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
    }

    /* Анимация появления формы */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Адаптивность для мобильных устройств */
    @media (max-width: 768px) {
        form {
            padding: 20px;
        }

        input {
            padding: 12px;
            font-size: 14px;
        }

        input[type="submit"] {
            padding: 12px;
            font-size: 16px;
        }
    }

    /* Стили для подсказок при наведении */
    input:hover {
        border-color: #bdc3c7;
    }

    /* Стили для неактивных полей */
    input:disabled {
        background-color: #f5f5f5;
        cursor: not-allowed;
    }
</style>