<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить рецепт</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="nav">
        <ul class="nav-list">
            <li><a href="../index.php" class="nav-link">← На главную</a></li>
        </ul>
    </nav>

    <div class="container">
        <?php if (isset($_GET['error'])): ?>
            <div class="message error">
                <?php 
                switch($_GET['error']) {
                    case 'empty_fields':
                        echo '❌ Пожалуйста, заполните все поля';
                        break;
                    case 'database_error':
                        echo '❌ Ошибка базы данных. Попробуйте еще раз';
                        break;
                }
                ?>
            </div>
        <?php endif; ?>

        <div class="form-container fade-in">
            <h2>🍳 Добавить новый рецепт</h2>
            
            <form action="../scripts/add_recipe_script.php" method="POST">
                <div class="form-group">
                    <label for="name">Название рецепта:</label>
                    <input type="text" id="name" name="name" required placeholder="Введите название блюда">
                </div>

                <div class="form-group">
                    <label for="ingredient">Ингредиенты:</label>
                    <textarea id="ingredient" name="ingredient" required placeholder="Список ингредиентов с указанием количества"></textarea>
                </div>

                <div class="form-group">
                    <label for="instruction">Инструкция приготовления:</label>
                    <textarea id="instruction" name="instruction" required placeholder="Пошаговая инструкция приготовления"></textarea>
                </div>

                <div class="form-group">
                    <label for="cook_time">Время приготовления:</label>
                    <input type="text" id="cook_time" name="cook_time" required placeholder="Например: 30 минут, 1 час 15 минут">
                </div>

                <button type="submit" class="submit-btn">✨ Добавить рецепт</button>
            </form>
        </div>
    </div>
</body>
</html>