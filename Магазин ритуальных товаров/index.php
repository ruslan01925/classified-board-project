<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Aglos — Магазин ритуальных товаров: гробы, кресты, венки">
    <title>Aglos — Магазин ритуальных товаров</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, Helvetica, sans-serif; background: #f5f7fa; color: #1f2937; }
        header { background: linear-gradient(135deg, #374151, #111827); color: #fff; padding: 24px 16px; text-align: center; }
        header h1 { font-size: 28px; margin-bottom: 6px; }
        header p { color: #e5e7eb; }

        .container { max-width: 1100px; margin: 0 auto; padding: 24px 16px; }
        .grid { display: grid; grid-template-columns: 1fr; gap: 20px; justify-items: center; max-width: 400px; margin: 0 auto; }

        .card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.06); transition: transform .2s ease, box-shadow .2s ease; display: flex; flex-direction: column; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.1); }
        .card img { width: 100%; height: 220px; object-fit: cover; background: #e5e7eb; }
        .card-body { padding: 16px; display: flex; flex-direction: column; gap: 10px; flex: 1; }
        .card-title { font-size: 20px; font-weight: 700; color: #111827; }
        .card-text { color: #6b7280; line-height: 1.5; }
        .card-actions { margin-top: auto; }
        .btn { display: inline-block; background: #111827; color: #fff; text-decoration: none; padding: 10px 14px; border-radius: 8px; transition: background .2s ease; }
        .btn:hover { background: #0b1220; }

        /* Нижняя панель с контактами и соцсетями */
        .footer { background: #111827; color: #e5e7eb; margin-top: 32px; }
        .footer-inner { max-width: 1100px; margin: 0 auto; padding: 28px 16px; }
        .footer-title { font-size: 16px; font-weight: 700; color: #fff; margin-bottom: 10px; }
        .footer-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 24px; align-items: start; }
        .contacts { line-height: 1.7; }
        .contacts a { color: #9ca3af; text-decoration: none; }
        .contacts a:hover { color: #ffffff; }
        .socials { display: flex; gap: 12px; flex-wrap: wrap; }
        .socials a { display: inline-block; padding: 10px 12px; background: #1f2937; color: #e5e7eb; border-radius: 8px; text-decoration: none; font-size: 14px; transition: background .2s ease, transform .2s ease; }
        .socials a:hover { background: #273248; transform: translateY(-2px); }
        .copyright { border-top: 1px solid rgba(255,255,255,0.08); margin-top: 20px; padding-top: 14px; font-size: 13px; color: #9ca3af; text-align: center; }

        @media (max-width: 700px) { .footer-grid { grid-template-columns: 1fr; } }
    </style>
    <!-- Если понадобится иконпак, можно подключить его позже -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> -->
    
    <!-- Укажите свой фавикон, если есть -->
    <!-- <link rel="icon" type="image/x-icon" href="/favicon.ico"> -->
</head>
<body>
    <header>
        <h1>Aglos — Магазин ритуальных товаров</h1>
        <p>Выберите необходимую категорию: гробы</p>
    </header>

    <main class="container">
        <section class="grid">
            <article class="card">
                <img src="https://images.unsplash.com/photo-1523419409543-a5e549c1cdd9?q=80&w=1600&auto=format&fit=crop" alt="Гробы">
                <div class="card-body">
                    <h2 class="card-title">Гробы</h2>
                    <p class="card-text">Классические и премиальные модели из различных пород дерева.</p>
                    <div class="card-actions">
                        <a class="btn" href="pages/grobs.php">Перейти к товарам</a>
                        <a class="btn" href="pages/add_grob.php" style="background: #dc2626; margin-left: 8px;">+ Добавить</a>
                    </div>
                </div>
            </article>

        </section>
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-grid">
                <div class="contacts">
                    <div class="footer-title">Контакты Aglos</div>
                    <div>Телефон: <a href="tel:+70000000000">+7 (000) 000-00-00</a></div>
                    <div>Email: <a href="mailto:info@aglos.example">info@aglos.example</a></div>
                    <div>Адрес: г. Примерск, ул. Памятная, 10</div>
                    <div>Время работы: ежедневно 09:00–20:00</div>
                </div>
                <div>
                    <div class="footer-title">Мы в социальных сетях</div>
                    <div class="socials">
                        <a href="#vk" aria-label="VK">VK</a>
                        <a href="#tg" aria-label="Telegram">Telegram</a>
                        <a href="#wa" aria-label="WhatsApp">WhatsApp</a>
                        <a href="#ig" aria-label="Instagram">Instagram</a>
                    </div>
                </div>
            </div>
            <div class="copyright">© 2024 Aglos. Все права защищены.</div>
        </div>
    </footer>
    
    <!-- Кнопки добавления товаров для администратора -->
    <div style="position: fixed; bottom: 20px; right: 20px; display: flex; flex-direction: column; gap: 10px;">
        <a href="pages/add_grob.php" style="background: #dc2626; color: white; padding: 12px 16px; border-radius: 8px; text-decoration: none; font-weight: bold; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);">+ Добавить гроб</a>
    </div>
</body>
</html>