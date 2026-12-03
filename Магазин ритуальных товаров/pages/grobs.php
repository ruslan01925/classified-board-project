<?php
include("../modules/link.php");
$result = mysqli_query($link, "SELECT * FROM grobs");
for ($grob = []; $row = mysqli_fetch_assoc($result); $grob[] = $row);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог гробов</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
       
        .add-btn {
            display: inline-block;
            background: #ff6b6b;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }
        
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
        }
        
        .product-content {
            padding: 20px;
        }
        
        .product-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            line-height: 1.3;
        }
        
        .product-description {
            color: #666;
            line-height: 1.5;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        
        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ff6b6b;
            margin-bottom: 15px;
        }
        
        .product-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .detail-item {
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
        }
        
        .detail-label {
            font-weight: bold;
            color: #555;
        }
        
        .detail-value {
            color: #333;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .btn-edit {
            background: #4ecdc4;
            color: white;
        }
        
        .btn-edit:hover {
            background: #45b7b8;
        }
        
        .btn-delete {
            background: #ff6b6b;
            color: white;
        }
        
        .btn-delete:hover {
            background: #ff5252;
        }
        
        .empty-state {
            text-align: center;
            color: white;
            padding: 60px 20px;
        }
        
        .empty-state h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
        }
        
        .back-btn {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 25px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            background: rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="../index.php" class="back-btn">← Назад к каталогу</a>
            <h1>Каталог гробов</h1>
            <a href="add_grob.php" class="add-btn">+ Добавить новый товар</a>
        </div>
        
        <div class="products-grid">
            <?php if (count($grob) > 0): ?>
                <?php foreach ($grob as $grob): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if (!empty($grob['images'])): ?>
                                <img src="<?php echo htmlspecialchars($grob['images']); ?>" alt="<?php echo htmlspecialchars($grob['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <span>Изображение не загружено</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-content">
                            <h3 class="product-title"><?php echo htmlspecialchars($grob['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars($grob['description']); ?></p>
                            
                            <div class="product-price"><?php echo number_format($grob['price'], 0, ',', ' '); ?> ₽</div>
                            
                            <div class="product-details">
                                <div class="detail-item">
                                    <div class="detail-label">Материал:</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($grob['material']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Размер:</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($grob['size']); ?></div>
                                </div>
                            </div>
                            
                            <div class="product-actions">
                                <a href="edit_grob.php?id=<?php echo $grob['id']; ?>" class="btn btn-edit">Редактировать</a>
                                <a href="../scripts/delete_grob_script.php?id=<?php echo $grob['id']; ?>" class="btn btn-delete" onclick="return confirm('Вы уверены, что хотите удалить этот товар?')">Удалить</a>
                                <a href="grob_product.php?id=<?php echo $grob['id']; ?>" class="btn btn-product">Посмотреть</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <h3>Товары не найдены</h3>
                    <p>Добавьте первый товар, используя кнопку выше</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
   