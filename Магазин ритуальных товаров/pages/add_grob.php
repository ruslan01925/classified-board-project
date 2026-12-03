<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить товар</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 12px 32px rgba(0,0,0,0.18);
            overflow: hidden;
        }
        .card-header {
            background: #111827;
            color: #fff;
            padding: 18px 20px;
        }
        .card-header h1 {
            font-size: 20px;
            margin: 0;
        }
        .card-body { padding: 20px; }
        .form-group { margin-bottom: 14px; }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .form-group input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102,126,234,0.15);
        }
        .hint { color: #6b7280; font-size: 12px; margin-top: 6px; }
        .actions { margin-top: 6px; display: flex; gap: 10px; }
        .btn {
            flex: 1;
            padding: 12px 14px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
        }
        .btn-primary { background: #dc2626; color: #fff; }
        .btn-primary:hover { background: #b91c1c; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(220,38,38,0.25); }
        .btn-secondary { background: #f3f4f6; color: #111827; text-decoration: none; text-align: center; }
        .btn-secondary:hover { background: #e5e7eb; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(17,24,39,0.08); }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <h1>Добавить товар</h1>
        </div>
        <div class="card-body">
            <form action="../scripts/add_grob_script.php" method="POST">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Название">
                </div>
                <div class="form-group">
                    <input type="text" name="description" placeholder="Описание">
                </div>
                <div class="form-group">
                    <input type="text" name="price" placeholder="Цена">
                </div>
                <div class="form-group">
                    <input type="text" name="material" placeholder="Материал">
                </div>
                <div class="form-group">
                    <input type="text" name="size" placeholder="Размер">
                </div>
                <div class="form-group">
                    <input type="text" name="images" placeholder="Ссылка на изображение (URL)">
                    <div class="hint">Укажите прямую ссылку на изображение товара.</div>
                </div>
                <div class="actions">
                    <input type="submit" class="btn btn-primary" value="Добавить">
                    <a href="grobs.php" class="btn btn-secondary">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>