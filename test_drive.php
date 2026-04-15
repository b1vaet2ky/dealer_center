<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

redirectIfNotLoggedIn();

$car_id = null;
$car = null;

if (isset($_GET['car_id']) && is_numeric($_GET['car_id'])) {
    $car_id = $_GET['car_id'];
    $stmt = $pdo->prepare("SELECT c.*, b.name as brand_name FROM cars c JOIN brands b ON c.brand_id = b.id WHERE c.id = ? AND c.in_stock = 1");
    $stmt->execute([$car_id]);
    $car = $stmt->fetch();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_id = $_POST['car_id'];
    $preferred_date = $_POST['preferred_date'];
    $preferred_time = $_POST['preferred_time'];
    
    // Проверка что дата не в прошлом
    if (strtotime($preferred_date) < strtotime(date('Y-m-d'))) {
        $error = 'Дата не может быть в прошлом';
    } else {
        $stmt = $pdo->prepare("INSERT INTO test_drive (user_id, car_id, preferred_date, preferred_time, status) VALUES (?, ?, ?, ?, 'новая')");
        if ($stmt->execute([$_SESSION['user_id'], $car_id, $preferred_date, $preferred_time])) {
            $success = 'Заявка на тест-драйв оформлена. Менеджер подтвердит запись';
        } else {
            $error = 'Ошибка при оформлении заявки';
        }
    }
}

// Получаем список авто для выбора, если car_id не передан
if (!$car_id) {
    $cars_stmt = $pdo->query("SELECT c.*, b.name as brand_name FROM cars c JOIN brands b ON c.brand_id = b.id WHERE c.in_stock = 1 ORDER BY b.name, c.model");
    $available_cars = $cars_stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Запись на тест-драйв - Дилерский центр</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="header-inner">
            <div class="logo">
                <a href="index.php"><img src="assets/images/logo.png" alt="АвтоПлюс - официальный диллерский центр"></a>

            </div>
            <nav>
                
                <a href="cars.php">Автомобили</a>
                <a href="profile.php">Личный кабинет</a>
                <a href="logout.php">Выход</a>
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <a href="admin/" class="admin-link">Админ-панель</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    
    <main>
        <div class="testdrive-form-container">
            <h2>Запись на тест-драйв</h2>
            
            <?php if ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
                <p><a href="profile.php">Перейти в личный кабинет</a></p>
            <?php elseif ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php else: ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Выберите автомобиль</label>
                        <?php if ($car): ?>
                            <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
                            <p class="selected-car"><strong><?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?></strong></p>
                            <a href="test_drive.php" class="change-car">Выбрать другой автомобиль</a>
                        <?php else: ?>
                            <select name="car_id" required>
                                <option value="">-- Выберите автомобиль --</option>
                                <?php foreach ($available_cars as $car_item): ?>
                                    <option value="<?= $car_item['id'] ?>">
                                        <?= htmlspecialchars($car_item['brand_name'] . ' ' . $car_item['model'] . ' - ' . number_format($car_item['price'], 0, '', ' ') . ' ₽') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Предпочитаемая дата</label>
                        <input type="date" name="preferred_date" min="<?= date('Y-m-d') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Предпочитаемое время</label>
                        <input type="time" name="preferred_time" min="09:00" max="20:00" required>
                        <small>Режим работы: 09:00 - 20:00</small>
                    </div>
                    
                    <button type="submit" class="sub-filter">Записаться на тест-драйв</button>
                    <?php if ($car): ?>
                        <a href="car_detail.php?id=<?= $car['id'] ?>" class="cancel-link">Отмена</a>
                    <?php else: ?>
                        <a href="cars.php" class="cancel-link">В каталог</a>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>
    </main>
    
    <footer>
        <p>&copy; 2026 АвтоПлюс. Все права защищены</p>
    </footer>
</body>
</html>