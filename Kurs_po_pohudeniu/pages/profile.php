<?php
session_start();
include("../assets/modules/link.php");

// Проверка авторизации
if (!isset($_COOKIE['id_profile'])) {
    header("Location: autorization.php");
    exit();
}

$id = intval($_COOKIE['id_profile']);
if ($id <= 0) {
    header("Location: autorization.php");
    exit();
}

// Получение данных профиля
$result = mysqli_query($link, "SELECT * FROM profiles WHERE id=" . mysqli_real_escape_string($link, $id)) or die(mysqli_error($link));
$profiles = [];
while ($row = mysqli_fetch_assoc($result)) {
    $profiles[] = $row;
}

// Проверка наличия данных профиля
if (empty($profiles)) {
    header("Location: autorization.php");
    exit();
}

$profile = $profiles[0];

// Инициализация переменных с проверкой на существование
$height = isset($profile['height']) ? floatval($profile['height']) / 100 : 0;
$weight = isset($profile['weight']) ? floatval($profile['weight']) : 0;
$gender = isset($profile['gender']) ? $profile['gender'] : '';
$waist = isset($profile['talia']) ? floatval($profile['talia']) : 0;
$hips = isset($profile['bedro']) ? floatval($profile['bedro']) : 0;

// Проверка на наличие необходимых данных
if ($height <= 0 || $weight <= 0) {
    die("Ошибка: Необходимо заполнить данные о росте и весе");
}

$bmi = $weight / ($height * $height);

// Получение текущей цели пользователя
$goal_query = mysqli_query($link, "SELECT * FROM goals WHERE profile_id=$id ORDER BY created_at DESC LIMIT 1");
$current_goal = mysqli_fetch_assoc($goal_query);

// Получение истории веса
$weight_history_query = mysqli_query($link, "SELECT * FROM weight_history WHERE profile_id=$id ORDER BY date DESC LIMIT 5");
$weight_history = [];
while ($row = mysqli_fetch_assoc($weight_history_query)) {
    $weight_history[] = $row;
}

// Расчет прогресса к цели
if ($current_goal) {
    $start_weight = floatval($current_goal['start_weight']);
    $target_weight = floatval($current_goal['target_weight']);
    $weight_difference = $start_weight - $target_weight;
    $current_difference = $weight - $target_weight;
    
    if ($weight_difference > 0) {
        $progress_percentage = min(100, round(($start_weight - $weight) / $weight_difference * 100));
    } else {
        $progress_percentage = 0;
    }
    
    $days_left = ceil((strtotime($current_goal['target_date']) - time()) / (60 * 60 * 24));
    $weight_per_week = $weight_difference / ($days_left / 7);
} else {
    $progress_percentage = 0;
    $days_left = 0;
    $weight_per_week = 0;
    $target_weight = $weight;
}

// Расчет процента жира в организме
if ($gender == 'male') {
    // Формула для мужчин (формула ВМС США)
    $body_fat = 495 / (1.0324 - 0.19077 * log10($waist - $hips) + 0.15456 * log10($height * 100)) - 450;
    $ideal_body_fat = 15; // Идеальный процент жира для мужчин
} else {
    // Формула для женщин (формула ВМС США)
    $body_fat = 495 / (1.29579 - 0.35004 * log10($waist + $hips - $height * 100) + 0.22100 * log10($height * 100)) - 450;
    $ideal_body_fat = 22; // Идеальный процент жира для женщин
}

// Определение категории процента жира
if ($gender == 'male') {
    if ($body_fat < 6) {
        $body_fat_status = "Очень низкий";
    } elseif ($body_fat < 14) {
        $body_fat_status = "Спортивный";
    } elseif ($body_fat < 18) {
        $body_fat_status = "Фитнес";
    } elseif ($body_fat < 25) {
        $body_fat_status = "Средний";
    } else {
        $body_fat_status = "Высокий";
    }
} else {
    if ($body_fat < 14) {
        $body_fat_status = "Очень низкий";
    } elseif ($body_fat < 21) {
        $body_fat_status = "Спортивный";
    } elseif ($body_fat < 25) {
        $body_fat_status = "Фитнес";
    } elseif ($body_fat < 32) {
        $body_fat_status = "Средний";
    } else {
        $body_fat_status = "Высокий";
    }
}

// Расчет массы жира и мышечной массы
$fat_mass = $weight * ($body_fat / 100);
$lean_mass = $weight - $fat_mass;

if ($gender == 'male') {
    $ideal_weight = ($height * 100 - 100) * 0.9;
    
    if ($bmi < 20) {
        $weight_status = "Недостаточный вес";
    } elseif ($bmi < 25) {
        $weight_status = "Нормальный вес";
    } elseif ($bmi < 30) {
        $weight_status = "Избыточный вес";
    } else {
        $weight_status = "Ожирение";
    }
} else {
    $ideal_weight = ($height * 100 - 100) * 0.85;
    
    if ($bmi < 19) {
        $weight_status = "Недостаточный вес"; 
    } elseif ($bmi < 24) {
        $weight_status = "Нормальный вес";
    } elseif ($bmi < 29) {
        $weight_status = "Избыточный вес";
    } else {
        $weight_status = "Ожирение";
    }
}

$excess_weight = max(0, $weight - $ideal_weight);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="nav">
        <ul class="nav-list">
            <li><a href="../index.php" class="nav-link">На главную</a></li>
            <li><a href="autorization.php" class="nav-link">Выйти</a></li>
        </ul>
    </div>

    <div class="profile-container fade-in">
        <div class="profile-header">
            <h2>Мой профиль</h2>
            <p>Добро пожаловать, <?php echo $profile['name']; ?>!</p>
        </div>

        <div class="profile-info">
            <div class="info-card">
                <h3>Личная информация</h3>
                <p><strong>Имя:</strong> <?php echo $profile['name']; ?></p>
                <p><strong>Email:</strong> <?php echo $profile['email']; ?></p>
                <p><strong>Телефон:</strong> <?php echo $profile['phone']; ?></p>
            </div>

            <div class="info-card">
                <h3>Физические параметры</h3>
                <p><strong>Рост:</strong> <?php echo isset($profile['height']) ? $profile['height'] : '0'; ?> см</p>
                <p><strong>Вес:</strong> <?php echo isset($profile['weight']) ? $profile['weight'] : '0'; ?> кг</p>
                <p><strong>Талия:</strong> <?php echo isset($profile['talia']) ? $profile['talia'] : '0'; ?> см</p>
                <p><strong>Бедра:</strong> <?php echo isset($profile['bedro']) ? $profile['bedro'] : '0'; ?> см</p>
                <p><strong>Таз:</strong> <?php echo isset($profile['taz']) ? $profile['taz'] : '0'; ?> см</p>
                <a href="edit_profile.php?id=<?php echo $profile['id']; ?>" class="edit-link">Редактировать</a>
            </div>

            <?php if ($current_goal): ?>
            <div class="info-card">
                <h3>Установленная цель</h3>
                <p><strong>Начальный вес:</strong> <?php echo $current_goal['start_weight']; ?> кг</p>
                <p><strong>Целевой вес:</strong> <?php echo $current_goal['target_weight']; ?> кг</p>
                <p><strong>Целевая дата:</strong> <?php echo date('d.m.Y', strtotime($current_goal['target_date'])); ?></p>
                <?php if (!empty($current_goal['comment'])): ?>
                <p><strong>Комментарий:</strong> <?php echo htmlspecialchars($current_goal['comment']); ?></p>
                <?php endif; ?>
                <a href="edit_goal.php?id=<?php echo $current_goal['id']; ?>" class="edit-link">Изменить цель</a>
            </div>
            <?php else: ?>
            <div class="info-card">
                <h3>Установленная цель</h3>
                <p>Цель ещё не установлена.</p>
                <a href="set_goal.php" class="edit-link">Установить цель</a>
            </div>
            <?php endif; ?>

            <div class="info-card">
                <h3>Анализ состава тела</h3>
                <p><strong>Процент жира:</strong> <?php echo round($body_fat, 1); ?>%</p>
                <p><strong>Категория:</strong> <?php echo $body_fat_status; ?></p>
                <p><strong>Идеальный процент жира:</strong> <?php echo $ideal_body_fat; ?>%</p>
                <p><strong>Масса жира:</strong> <?php echo round($fat_mass, 1); ?> кг</p>
                <p><strong>Мышечная масса:</strong> <?php echo round($lean_mass, 1); ?> кг</p>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-value"><?php echo isset($profile['weight']) ? $profile['weight'] : '0'; ?> кг</div>
                <div class="stat-label">Текущий вес</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $profiles[0]['height']; ?> см</div>
                <div class="stat-label">Рост</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $profiles[0]['talia']; ?> см</div>
                <div class="stat-label">Талия</div>
            </div>
        </div>

        <div class="progress-container">
            <h3>Прогресс похудения</h3>
            <?php if ($current_goal): ?>
                <div class="goal-info">
                    <p><strong>Начальный вес:</strong> <?php echo $current_goal['start_weight']; ?> кг</p>
                    <p><strong>Целевой вес:</strong> <?php echo $current_goal['target_weight']; ?> кг</p>
                    <p><strong>Целевая дата:</strong> <?php echo date('d.m.Y', strtotime($current_goal['target_date'])); ?></p>
                    <p><strong>Осталось дней:</strong> <?php echo $days_left; ?></p>
                    <p><strong>Необходимо сбрасывать в неделю:</strong> <?php echo round($weight_per_week, 2); ?> кг</p>
                </div>
            <?php endif; ?>
            
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo 100; ?>%;"></div>
            </div>
            <div class="progress-label">
                <?php 
                if ($current_goal) {
                    echo "Прогресс: " . $progress_percentage . "%";
                    echo "<br>Осталось сбросить: " . round($current_difference, 1) . " кг";
                } else {
                    echo "Цель не установлена";
                }
                ?>
            </div>
            
            <div class="weight-history">
                <h4>История веса</h4>
                <?php if (!empty($weight_history)): ?>
                    <table>
                        <tr>
                            <th>Дата</th>
                            <th>Вес</th>
                            <th>Изменение</th>
                        </tr>
                        <?php foreach ($weight_history as $record): ?>
                            <tr>
                                <td><?php echo date('d.m.Y', strtotime($record['date'])); ?></td>
                                <td><?php echo $record['weight']; ?> кг</td>
                                <td><?php 
                                    $change = $record['weight'] - $weight;
                                    echo ($change > 0 ? '+' : '') . round($change, 1) . ' кг';
                                ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>История веса пока пуста</p>
                <?php endif; ?>
            </div>
            
            <div class="goal-actions">
                <?php if (!$current_goal): ?>
                    <a href="set_goal.php" class="btn">Установить цель</a>
                <?php else: ?>
                    <a href="update_weight.php" class="btn">Обновить вес</a>
                    <a href="edit_goal.php?id=<?php echo $current_goal['id']; ?>" class="btn">Изменить цель</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>