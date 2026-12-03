<?php
include("../modules/link.php");
$id = $_GET['id'];
$result = mysqli_query($link, "SELECT * FROM food WHERE id = $id");
$food = mysqli_fetch_assoc($result);

if (!$food) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($food['name']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="nav">
        <ul class="nav-list">
            <li><a href="../index.php" class="nav-link">← На главную</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="recipe-detail fade-in">
            <h1>🍳 <?php echo htmlspecialchars($food['name']); ?></h1>
            
            <div class="recipe-info">
                <div class="recipe-section">
                    <h3>⏰ Время приготовления</h3>
                    <p><?php echo htmlspecialchars($food['cook_time']); ?></p>
                </div>
                
                <div class="recipe-section">
                    <h3>🛒 Ингредиенты</h3>
                    <p><?php echo nl2br(htmlspecialchars($food['ingredient'])); ?></p>
                </div>
            </div>
            
            <div class="recipe-section">
                <h3>👨‍🍳 Инструкция приготовления</h3>
                <p><?php echo nl2br(htmlspecialchars($food['instruction'])); ?></p>
            </div>
            
            <div class="text-center">
                <a href="delete_recipe_script.php?id=<?php echo $food['id']; ?>" 
                   class="delete-btn" 
                   onclick="return confirm('Вы уверены, что хотите удалить этот рецепт?')">
                    🗑️ Удалить рецепт
                </a>
            </div>
        </div>
    </div>
</body>
</html>