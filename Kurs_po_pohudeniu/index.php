<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Профессиональные курсы по похудению с индивидуальным подходом">
    <meta name="keywords" content="похудение, курсы, фитнес, здоровый образ жизни">
    <title>Курсы по похудению - Ваш путь к здоровому телу</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-color: #ffffff;
        }

        header {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 1rem;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        nav {
            background-color: white;
            padding: 1rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 2rem;
        }

        nav a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #4CAF50;
        }

        .hero {
            background-color: #4CAF50;
            /* Fallback цвет */
            background-image: url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            color: #2c5c2d;
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .cta-button {
            display: inline-block;
            padding: 1rem 2rem;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .cta-button:hover {
            background-color: #45a049;
        }

        .features {
            padding: 4rem 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-card i {
            font-size: 2.5rem;
            color: #4CAF50;
            margin-bottom: 1rem;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                align-items: center;
                gap: 1rem;
            }

            .hero h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <header>
        <h1>Курсы по похудению</h1>
        <p>Достигните своей цели с помощью профессиональных тренеров</p>
    </header>

    <nav>
        <ul>
            <li><a href="#"><i class="fas fa-home" aria-label="Главная"></i> Главная</a></li>
            <li><a href="#"><i class="fas fa-book" aria-label="Курсы"></i> Курсы</a></li>
            <li><a href="#"><i class="fas fa-user" aria-label="О нас"></i> О нас</a></li>
            <li><a href="pages/autorization.php"><i class="fas fa-envelope" aria-label="Контакты"></i> Контакты</a></li>
            <?
            if (isset($_COOKIE['id_profile'])) { ?>
                <li><a href="pages/profile.php"><i class="fas fa-user" aria-label="О нас"></i> Профил</a></li>;
            <? } else { ?>
                <li><a href="pages/autorization.php"><i class="fas fa-user" aria-label="О нас"></i> Авторизация</a></li>;
            <? } ?>

        </ul>
    </nav>

    <section class="hero">
        <main class="hero-content">
            <h1>Начните свой путь к здоровому образу жизни</h1>
            <p>Профессиональные курсы по похудению с индивидуальным подходом</p>
            <a href="pages/add_profile.php" class="cta-button">Записаться на курс</a>
        </main>
    </section>

    <section class="features">
        <div class="feature-card">
            <i class="fas fa-dumbbell" aria-label="Тренировки"></i>
            <h3>Индивидуальный подход</h3>
            <p>Программа тренировок, разработанная специально под ваши цели</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-utensils" aria-label="Питание"></i>
            <h3>Правильное питание</h3>
            <p>Сбалансированный рацион и рекомендации по питанию</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-users" aria-label="Поддержка"></i>
            <h3>Поддержка 24/7</h3>
            <p>Постоянная связь с тренером и группой единомышленников</p>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Курсы по похудению. Все права защищены.</p>
    </footer>
</body>

</html>