<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$brands_stmt = $pdo->query("SELECT * FROM brands ORDER BY name");
$brands = $brands_stmt->fetchAll();

$where = "WHERE c.in_stock = 1";
$params = [];

if (isset($_GET['brand']) && $_GET['brand'] > 0) {
    $where .= " AND c.brand_id = ?";
    $params[] = $_GET['brand'];
}

if (isset($_GET['min_price']) && $_GET['min_price'] > 0) {
    $where .= " AND c.price >= ?";
    $params[] = $_GET['min_price'];
}

if (isset($_GET['max_price']) && $_GET['max_price'] > 0) {
    $where .= " AND c.price <= ?";
    $params[] = $_GET['max_price'];
}

if (isset($_GET['transmission']) && $_GET['transmission'] != '') {
    $where .= " AND c.transmission = ?";
    $params[] = $_GET['transmission'];
}

$query = "SELECT c.*, b.name as brand_name FROM cars c JOIN brands b ON c.brand_id = b.id $where ORDER BY c.id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$cars = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог автомобилей - Дилерский центр</title>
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
        <div class="catalog-container">
            <aside class="filters">
                <h3>Фильтр автомобилей</h3>
                <form method="GET">
                    <div class="form-group">
                        <label>Марка</label>
                        <select name="brand">
                            <option value="0">Все марки</option>
                            <?php foreach ($brands as $brand): ?>
                                <option value="<?= $brand['id'] ?>" <?= (isset($_GET['brand']) && $_GET['brand'] == $brand['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($brand['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Цена от (₽)</label>
                        <input type="number" name="min_price" value="<?= $_GET['min_price'] ?? '' ?>" placeholder="0">
                    </div>
                    
                    <div class="form-group">
                        <label>Цена до (₽)</label>
                        <input type="number" name="max_price" value="<?= $_GET['max_price'] ?? '' ?>" placeholder="10 000 000">
                    </div>
                    
                    <div class="form-group">
                        <label>Коробка передач</label>
                        <select name="transmission">
                            <option value="">Любая</option>
                            <option value="механическая" <?= (isset($_GET['transmission']) && $_GET['transmission'] == 'механическая') ? 'selected' : '' ?>>Механическая</option>
                            <option value="автоматическая" <?= (isset($_GET['transmission']) && $_GET['transmission'] == 'автоматическая') ? 'selected' : '' ?>>Автоматическая</option>
                            <option value="робот" <?= (isset($_GET['transmission']) && $_GET['transmission'] == 'робот') ? 'selected' : '' ?>>Робот</option>
                            <option value="вариатор" <?= (isset($_GET['transmission']) && $_GET['transmission'] == 'вариатор') ? 'selected' : '' ?>>Вариатор</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="sub-filter">Применить фильтр</button>
                    <a href="cars.php" class="reset-link">Сбросить</a>
                </form>
            </aside>
            
            <div class="catalog-content">
                <h2>Все автомобили</h2>
                <div class="car-grid">
                    <?php if (count($cars) > 0): ?>
                        <?php foreach ($cars as $car): ?>
                            <div class="car-card">
                                <img src="assets/images/<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?>" onerror="this.src='assets/images/no-image.jpg'">
                                <h3><?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?></h3>
                                <p>Год: <?= $car['year'] ?></p>
                                <p>Объем: <?= $car['engine_volume'] ?> л</p>
                                <p>КПП: <?= $car['transmission'] ?></p>
                                <p class="price"><?= number_format($car['price'], 0, '', ' ') ?> ₽</p>
                                <a href="car_detail.php?id=<?= $car['id'] ?>" class="btn-small">Подробнее</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-results">Автомобилей по заданным критериям не найдено</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; 2026 АвтоПлюс. Все права защищены</p>
    </footer>
</body>
</html>