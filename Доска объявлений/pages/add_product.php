<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form enctype="multipart/form-data" method="POST" action="../assets/scripts/add_product_script.php">
        <input type="text" name="name" placeholder="Введите название">
        <input type="text" name="description" placeholder="Описание">
        <input type="text" name="price" placeholder="Введите цену">
        <input type="text" name="category" placeholder="Категория">
        <input type="file" name="images" placeholder="Картинка">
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
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 500px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 16px;
        transition: all 0.3s ease;
        outline: none;
    }

    input:focus {
        border-color: #4CAF50;
        box-shadow: 0 0 8px rgba(76, 175, 80, 0.2);
    }

    input::placeholder {
        color: #999;
    }

    /* Стилизация поля для загрузки файла */
    input[type="file"] {
        padding: 10px;
        background-color: #f8f9fa;
        cursor: pointer;
    }

    input[type="file"]::-webkit-file-upload-button {
        background-color: #4CAF50;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-right: 10px;
        transition: background-color 0.3s;
    }

    input[type="file"]::-webkit-file-upload-button:hover {
        background-color: #45a049;
    }

    /* Стилизация кнопки отправки */
    input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 15px;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
    }

    /* Анимация появления формы */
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

    form {
        animation: fadeIn 0.5s ease-out;
    }

    /* Адаптивность для мобильных устройств */
    @media (max-width: 600px) {
        form {
            padding: 20px;
        }

        input {
            padding: 10px;
            font-size: 14px;
        }

        input[type="submit"] {
            padding: 12px;
            font-size: 16px;
        }
    }
</style>

