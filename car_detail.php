<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: cars.php');
    exit;
}

$car_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT c.*, b.name as brand_name FROM cars c JOIN brands b ON c.brand_id = b.id WHERE c.id = ?");
$stmt->execute([$car_id]);
$car = $stmt->fetch();

if (!$car) {
    header('Location: cars.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?> - Дилерский центр</title>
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
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php">Личный кабинет</a>
                    <a href="logout.php">Выход (<?= htmlspecialchars($_SESSION['user_name']) ?>)</a>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="admin/" class="admin-link">Админ-панель</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php">Вход</a>
                    <a href="register.php">Регистрация</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    
    <main>
        <div class="car-detail">
            <div class="car-detail-image">
                <img src="assets/images/<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?>" onerror="this.src='assets/images/no-image.jpg'">
            </div>
            <div class="car-detail-info">
                <h2><?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?></h2>
                <div class="car-specs">
                    <p><strong>Год выпуска:</strong> <?= $car['year'] ?></p>
                    <p><strong>Объем двигателя:</strong> <?= $car['engine_volume'] ?> л</p>
                    <p><strong>Коробка передач:</strong> <?= $car['transmission'] ?></p>
                    <p><strong>Страна производитель:</strong> <?php 
                        $brand_stmt = $pdo->prepare("SELECT country FROM brands WHERE id = ?");
                        $brand_stmt->execute([$car['brand_id']]);
                        $brand_data = $brand_stmt->fetch();
                        echo htmlspecialchars($brand_data['country']);
                    ?></p>
                    <p class="price-large"><?= number_format($car['price'], 0, '', ' ') ?> ₽</p>
                    <p class="stock-status <?= $car['in_stock'] ? 'in-stock' : 'out-stock' ?>">
                        <?= $car['in_stock'] ? '✓ В наличии' : '✗ Нет в наличии' ?>
                    </p>
                </div>
                
                <?php if ($car['in_stock']): ?>
                    <div class="action-buttons">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="order_car.php?car_id=<?= $car['id'] ?>" class="sub-filter">Оформить заявку</a>
                            <a href="test_drive.php?car_id=<?= $car['id'] ?>" class="btn-secondary">Записаться на тест-драйв</a>
                        <?php else: ?>
                            <p class="auth-required">Для оформления заявки <a href="login.php">войдите</a> или <a href="register.php">зарегистрируйтесь</a></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; 2026 АвтоПлюс. Все права защищены</p>
    </footer>
</body>
</html>