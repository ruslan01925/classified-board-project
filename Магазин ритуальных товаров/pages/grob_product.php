<?php
include("../modules/link.php");
$id = $_GET['id'];
$result = mysqli_query($link, "SELECT * FROM grobs WHERE id = $id");
for ($grob = []; $row = mysqli_fetch_assoc($result); $grob[] = $row);
?>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <a href="grobs.php" class="back-btn">← Назад к каталогу</a>

        <div class="grob-product">
            <div class="grob-product-image">
                <?php if (!empty($grob[0]['images'])): ?>
                    <img src="<?php echo htmlspecialchars($grob[0]['images']); ?>" alt="<?php echo htmlspecialchars($grob[0]['name']); ?>">
                <?php else: ?>
                    <span class="no-image">Изображение не загружено</span>
                <?php endif; ?>
            </div>

            <div class="grob-product-content">
                <h1 class="title"><?php echo htmlspecialchars($grob[0]['name']); ?></h1>
                <p class="description"><?php echo htmlspecialchars($grob[0]['description']); ?></p>

                <div class="price"><?php echo number_format($grob[0]['price'], 0, ',', ' '); ?> ₽</div>

                <div class="details">
                    <div class="detail"><span>Материал:</span><strong><?php echo htmlspecialchars($grob[0]['material']); ?></strong></div>
                    <div class="detail"><span>Размер:</span><strong><?php echo htmlspecialchars($grob[0]['size']); ?></strong></div>
                </div>

                <div class="actions">
                    <a href="edit_grob.php?id=<?php echo $grob[0]['id']; ?>" class="btn btn-edit">Редактировать</a>
                    <a href="../scripts/delete_grob_script.php?id=<?php echo $grob[0]['id']; ?>" class="btn btn-delete" onclick="return confirm('Вы уверены, что хотите удалить этот товар?')">Удалить</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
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
        color: #1f2937;
    }
    .container {
        max-width: 1100px;
        margin: 0 auto;
    }
    .back-btn {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        color: #fff;
        padding: 10px 16px;
        text-decoration: none;
        border-radius: 24px;
        margin-bottom: 16px;
        transition: background .2s ease;
    }
    .back-btn:hover { background: rgba(255,255,255,0.3); }

    .grob-product {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 24px;
        background: #ffffff;
        padding: 20px;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    @media (max-width: 800px) {
        .grob-product { grid-template-columns: 1fr; }
    }

    .grob-product-image {
        width: 100%;
        height: 360px;
        background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        overflow: hidden;
    }
    .grob-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .no-image { color: #9ca3af; font-size: 14px; }

    .grob-product-content { display: flex; flex-direction: column; gap: 14px; }
    .title { font-size: 28px; color: #111827; }
    .description { color: #6b7280; line-height: 1.6; }
    .price { font-size: 24px; font-weight: 700; color: #dc2626; margin-top: 6px; }

    .details { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    @media (max-width: 500px) { .details { grid-template-columns: 1fr; } }
    .detail { background: #f8f9fa; padding: 10px 12px; border-radius: 8px; font-size: 14px; }
    .detail span { color: #6b7280; margin-right: 6px; }

    .actions { display: flex; gap: 10px; margin-top: 6px; }
    .btn {
        flex: 1;
        display: inline-block;
        padding: 12px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        text-align: center;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .btn-edit { background: #059669; color: #fff; }
    .btn-edit:hover { background: #047857; transform: translateY(-2px); box-shadow: 0 6px 14px rgba(5,150,105,0.25); }
    .btn-delete { background: #dc2626; color: #fff; }
    .btn-delete:hover { background: #b91c1c; transform: translateY(-2px); box-shadow: 0 6px 14px rgba(220,38,38,0.25); }
</style>