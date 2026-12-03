<?php
include("modules/link.php");
$result = mysqli_query($link, "SELECT * FROM food");
$food = [];
while ($row = mysqli_fetch_assoc($result)) {
    $food[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Кулинарная книга</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="container">
        <?php if (isset($_GET['success'])): ?>
            <div class="message success">
                <?php 
                switch($_GET['success']) {
                    case 'recipe_added':
                        echo '✅ Рецепт успешно добавлен!';
                        break;
                    case 'recipe_deleted':
                        echo '🗑️ Рецепт успешно удален!';
                        break;
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="message error">
                <?php 
                switch($_GET['error']) {
                    case 'invalid_id':
                        echo '❌ Неверный ID рецепта';
                        break;
                    case 'delete_failed':
                        echo '❌ Ошибка при удалении рецепта';
                        break;
                }
                ?>
            </div>
        <?php endif; ?>

        <div class="hero fade-in">
            <h1>🍳 Кулинарная книга</h1>
            <p>Откройте для себя удивительные рецепты и поделитесь своими кулинарными шедеврами</p>
            <a href="pages/add_recipe.php" class="add-recipe-btn">+ Добавить рецепт</a>
        </div>

        <div class="recipes-grid">
            <?php if (!empty($food)): ?>
                <?php foreach ($food as $recipe): ?>
                    <div class="recipe-card fade-in">
                        <h3><?php echo htmlspecialchars($recipe['name']); ?></h3>
                        <p><strong>Время приготовления:</strong> <?php echo htmlspecialchars($recipe['cook_time']); ?></p>
                        <p><strong>Ингредиенты:</strong> <?php echo htmlspecialchars(substr($recipe['ingredient'], 0, 100)) . (strlen($recipe['ingredient']) > 100 ? '...' : ''); ?></p>
                        <a href="pages/recipe.php?id=<?php echo $recipe['id']; ?>" class="recipe-link">Подробнее</a>
                        

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="recipe-card fade-in">

                    <h3>Пока рецептов нет</h3>
                    <p>Добавьте первый рецепт, чтобы начать создавать свою кулинарную коллекцию!</p>

                    <a href="pages/add_recipe.php" class="recipe-link">Добавить рецепт</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>