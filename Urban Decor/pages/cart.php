 

<?php
include('../assets/modules/link.php'); // Подключаем файл для установления соединения с базой данных

$id = isset($_COOKIE['id_profile']) && is_numeric($_COOKIE['id_profile']) ? intval($_COOKIE['id_profile']) : null; // Проверяем, установлен ли куки 'id_profile' и является ли он числом; если да, преобразуем его в целое число
if (!$id) { // Если id не установлен или не валиден
    die('Invalid Profile ID'); // Завершаем выполнение скрипта с сообщением об ошибке
}

$result = mysqli_query($link, "SELECT * FROM cart WHERE id_profile=$id") or die(mysqli_error($link)); // Выполняем SQL-запрос для получения всех товаров из корзины по идентификатору профиля; в случае ошибки выводим сообщение об ошибке
$cart = []; // Инициализируем пустой массив для хранения товаров из корзины
while ($row = mysqli_fetch_assoc($result)) { // Цикл для перебора всех строк результата запроса
    $cart[] = $row; // Добавляем каждую строку (товар) в массив корзины
}
var_export($cart);
$product = []; // Инициализируем пустой массив для хранения уникальных товаров
foreach ($cart as $item) { // Цикл по всем товарам в корзине
    $value = $item['id_product']; // Получаем идентификатор продукта из текущего товара
    $result = mysqli_query($link, "SELECT * FROM product WHERE id=$value") or die(mysqli_error($link)); // Выполняем SQL-запрос для получения деталей продукта по его идентификатору; в случае ошибки выводим сообщение об ошибке
    $arr = mysqli_fetch_assoc($result); // Получаем ассоциативный массив с данными о продукте

    $found = false; // Инициализируем флаг для проверки наличия продукта в массиве
    foreach ($product as &$prod) { // Цикл по всем продуктам в массиве
        if ($prod['id'] == $arr['id']) { // Проверяем, существует ли уже продукт с таким же идентификатором
            $prod['count']++; // Увеличиваем счетчик для существующего продукта
            $found = true; // Устанавливаем флаг, что продукт найден
            break; // Выходим из цикла, так как продукт уже найден
        }
    }
    if (!$found) { // Если продукт не найден в массиве
        $arr['count'] = 1; // Инициализируем счетчик для нового продукта
        $product[] = $arr; // Добавляем новый продукт в массив продуктов
    }
}


?>
<!DOCTYPE html>
<html lang="en"> <!-- Начало HTML-документа -->
<head>
    <meta charset="UTF-8"> <!-- Устанавливаем кодировку документа -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Настройки для адаптивности страницы -->
    <title>Document</title> <!-- Заголовок страницы -->
    <link rel="stylesheet" href="../assets/styles/style.css"> <!-- Подключаем CSS-стили -->
</head>
<body>
    <div class="main"> <!-- Основной контейнер страницы -->
        <div class="left"> <!-- Левый блок для отображения товаров -->
            <?php foreach ($product as $prod) { ?> <!-- Цикл по всем уникальным продуктам -->
                <div class="block"> <!-- Блок для отображения информации о каждом товаре -->
                    <div class="picture"> <!-- Блок для изображения товара -->
                        <p class="sale"><?php echo htmlspecialchars($prod['sale']); ?></p> <!-- Отображаем информацию о распродаже, если есть -->
                        <p class="new"><?php echo htmlspecialchars($prod['new']); ?></p> <!-- Отображаем информацию о новинках, если есть -->
                    </div>
                    <div class="inf"> <!-- Блок для информации о товаре -->
                        <p class="name"><?php echo htmlspecialchars($prod['name']); ?></p> <!-- Отображаем название товара -->
                        <p class="category"><?php echo htmlspecialchars($prod['category']); ?></p> <!-- Отображаем категорию товара -->
                        <p class="cost"><?php echo htmlspecialchars($prod['cost']); ?></p> <!-- Отображаем стоимость товара -->


                        <p class="count"><?php echo htmlspecialchars($prod['count']); ?></p> <!-- Отображаем количество товара в корзине -->
                        <form action="../assets/scripts/delete_script.php" method="POST">
                            <input type="submit" value="Удалить">
                            <input type="hidden" name="id_product" value="<?echo $prod['id']?>">
                            <input type="text" name="count_del" value="1">
                        </form>
                    </div>
                </div>
            <?php } ?> <!-- Конец цикла по продуктам -->
        </div>
    </div>
</body>
</html>


