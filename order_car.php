<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

redirectIfNotLoggedIn();

if (!isset($_GET['car_id']) || !is_numeric($_GET['car_id'])) {
    header('Location: cars.php');
    exit;
}

$car_id = $_GET['car_id'];
$stmt = $pdo->prepare("SELECT c.*, b.name as brand_name FROM cars c JOIN brands b ON c.brand_id = b.id WHERE c.id = ? AND c.in_stock = 1");
$stmt->execute([$car_id]);
$car = $stmt->fetch();

if (!$car) {
    header('Location: cars.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = trim($_POST['comment'] ?? '');
    
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, car_id, comment, status) VALUES (?, ?, ?, 'новая')");
    if ($stmt->execute([$_SESSION['user_id'], $car_id, $comment])) {
        $success = 'Заявка успешно оформлена. Менеджер свяжется с вами в ближайшее время';
    } else {
        $error = 'Ошибка при оформлении заявки';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оформление заявки - Дилерский центр</title>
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
        <div class="order-form-container">
            <h2>Оформление заявки на покупку</h2>
            <div class="order-car-info">
                <h3><?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?></h3>
                <p>Цена: <?= number_format($car['price'], 0, '', ' ') ?> ₽</p>
            </div>
            
            <?php if ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
                <p><a href="profile.php">Перейти в личный кабинет</a></p>
            <?php elseif ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php else: ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Комментарий к заказу (необязательно)</label>
                        <textarea name="comment" rows="4" placeholder="Ваши пожелания, вопросы по кредиту, трейд-ин и т.д."></textarea>
                    </div>
                    <button type="submit" class="sub-filter">Отправить заявку</button>
                    <a href="car_detail.php?id=<?= $car['id'] ?>" class="cancel-link">Отмена</a>
                </form>
            <?php endif; ?>
        </div>
    </main>
    
    <footer>
        <p>&copy; 2026 АвтоПлюс. Все права защищены</p>
    </footer>
</body>
</html>