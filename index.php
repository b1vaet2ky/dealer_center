<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Получаем последние 6 авто для показа на главной
$stmt = $pdo->prepare("SELECT c.*, b.name as brand_name FROM cars c JOIN brands b ON c.brand_id = b.id WHERE c.in_stock = 1 ORDER BY c.id DESC LIMIT 6");
$stmt->execute();
$latest_cars = $stmt->fetchAll();

// Получаем популярные авто (по количеству заявок)
$popular_stmt = $pdo->query("
    SELECT c.id, c.model, c.price, c.image, b.name as brand_name, COUNT(o.id) as order_count 
    FROM cars c 
    JOIN brands b ON c.brand_id = b.id 
    LEFT JOIN orders o ON c.id = o.car_id 
    WHERE c.in_stock = 1 
    GROUP BY c.id 
    ORDER BY order_count DESC 
    LIMIT 3
");
$popular_cars = $popular_stmt->fetchAll();

// Получаем статистику
$car_count_stmt = $pdo->query("SELECT COUNT(*) as count FROM cars WHERE in_stock = 1");
$car_count = $car_count_stmt->fetch()['count'];

$brand_count_stmt = $pdo->query("SELECT COUNT(*) as count FROM brands");
$brand_count = $brand_count_stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>АвтоПлюс - Официальный дилерский центр</title>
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
    
    <!-- Hero секция -->
    <section class="hero">
        <h2>Новые автомобили от официальных дилеров</h2>
        <p>Лучшие цены, кредит, трейд-ин, тест-драйв</p>
        <div class="hero-stats">
            <span><?= $car_count ?> автомобилей</span>
            <span><?= $brand_count ?> марок</span>
            <span>Кредит от 5%</span>
        </div>
        <a href="cars.php" class="btn-more">Смотреть автомобили</a>
    </section>

    <!-- Преимущества -->
    <section class="advantages">
        <h2>Почему выбирают нас</h2>
        <div class="advantages-grid">
            <div class="advantage-item">
                <div class="advantage-icon"><img src="assets/images/icon_auto.png" alt="Авто"></div>
                <h3>Официальный дилер</h3>
                <p>Гарантия качества и сервисного обслуживания</p>
            </div>
            <div class="advantage-item">
                <div class="advantage-icon"><img src="assets/images/icon_money.png" alt="Деньги"></div>
                <h3>Выгодные цены</h3>
                <p>Специальные предложения и скидки</p>
            </div>
            <div class="advantage-item">
                <div class="advantage-icon"><img src="assets/images/icon_kredit.png" alt="Кредит"></div>
                <h3>Помощь в кредите</h3>
                <p>Оформление автокредита на месте</p>
            </div>
            <div class="advantage-item">
                <div class="advantage-icon"><img src="assets/images/icon_servic.png" alt="Обслуживание"></div>
                <h3>Гарантийное обслуживание</h3>
                <p>3 года или 100 000 км пробега</p>
            </div>
        </div>
    </section>

    <main>
        <!-- Последние поступления -->
        <section class="latest-cars">
            <h2>Последние поступления</h2>
            <div class="car-grid">
                <?php if (count($latest_cars) > 0): ?>
                    <?php foreach ($latest_cars as $car): ?>
                        <div class="car-card">
                            <img src="assets/images/<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?>" onerror="this.src='assets/images/no-image.jpg'">
                            <div class="car-card-content">
                                <h3><?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?></h3>
                                <p>Год: <?= $car['year'] ?></p>
                                <p>Объем: <?= $car['engine_volume'] ?> л</p>
                                <p>КПП: <?= $car['transmission'] ?></p>
                                <p class="price"><?= number_format($car['price'], 0, '', ' ') ?> ₽</p>
                                <a href="car_detail.php?id=<?= $car['id'] ?>" class="btn-small">Подробнее</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-results">Автомобили скоро появятся</p>
                <?php endif; ?>
            </div>
        </section>
        
        <!-- Популярные автомобили -->
        <?php if (count($popular_cars) > 0): ?>
        <section class="popular-cars">
            <h2>Популярные модели</h2>
            <div class="car-grid">
                <?php foreach ($popular_cars as $car): ?>
                    <div class="car-card popular">
                        <div class="popular-badge">Хит продаж</div>
                        <img src="assets/images/<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?>" onerror="this.src='assets/images/no-image.jpg'">
                        <div class="car-card-content">
                            <h3><?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?></h3>
                            <p class="price"><?= number_format($car['price'], 0, '', ' ') ?> ₽</p>
                            <a href="car_detail.php?id=<?= $car['id'] ?>" class="btn-small">Подробнее</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <!-- Спецпредложение -->
    <section class="special-offer">
        <div class="offer-content">
            <h2>Специальное предложение</h2>
            <p>Кредит под 0% на первые 6 месяцев при покупке любого автомобиля</p>
            <p class="offer-dates">Акция действует до 31 декабря 2026 года</p>
            <a href="cars.php" class="btn-more">Узнать подробнее</a>
        </div>
    </section>
    
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h4>АвтоПлюс</h4>
                <p>Официальный дилерский центр</p>
                <p>Работаем с 2010 года</p>
            </div>
            <div class="footer-section">
                <h4>Контакты</h4>
                <p>Телефон: +7 (999) 123-45-67</p>
                <p>Email: info@autoplus.ru</p>
                <p>Адрес: г. Москва, ул. Автомобильная, 10</p>
            </div>
            <div class="footer-section">
                <h4>Режим работы</h4>
                <p>Пн-Пт: 09:00 - 20:00</p>
                <p>Сб-Вс: 10:00 - 18:00</p>
            </div>
        </div>
        <p class="copyright">&copy; 2026 АвтоПлюс. Все права защищены</p>
    </footer>
</body>
</html>