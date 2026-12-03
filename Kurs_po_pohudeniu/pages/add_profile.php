<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление профиля - Курсы по похудению</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        form {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            animation: slideUp 0.5s ease-out;
        }

        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
        }

        input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
        }

        input:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 10px rgba(76, 175, 80, 0.2);
        }

        input::placeholder {
            color: #999;
        }

        input[type="submit"] {
            background: #4CAF50;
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
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
        }

        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: #2c3e50;
            text-decoration: none;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #4CAF50;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            form {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }

            input {
                padding: 12px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <a href="../index.php" class="back-link">
        <i class="fas fa-arrow-left"></i> На главную
    </a>
    <form action="../assets/scripts/add_profile_script.php" method="POST">
        <h1>Добавление профиля</h1>
        <input type="text" name="name" placeholder="Введите ваше имя*" required>
        <input type="tel" name="phone" placeholder="Введите номер телефона*" required>
        <input type="email" name="email" placeholder="Введите email*" required>
        <input type="password" name="password" placeholder="Введите пароль*" required>
        <input type="password" name="password_confirm" placeholder="Подтвердите пароль*" required>
        <select name="gender" id="gender" required>
            <option value="">Выберите пол</option>
            <option value="male">Мужской</option>
            <option value="female">Женский</option>
        </select>
        <input type="date" name="birthday" id="birthday" required>
        <input type="text" name="height" placeholder="Введите ваш рост">
        <input type="text" name="weight" placeholder="Введите ваш вес">
        <input type="text" name="current_weight" placeholder="Введите ваш текущий вес">
        <input type="text" name="talia" placeholder="Введите вашу талию">
        <input type="text" name="bedro" placeholder="Введите ваши бедра">
        <input type="text" name="taz" placeholder="Введите ваш таз">
        <input type="submit" value="Создать профиль">
    </form>
    <?php
    if (isset($_SESSION['error'])) {
        echo $_SESSION['error'];
    }
    $_SESSION['error'] = NULL;
    ?>
</body>

</html>