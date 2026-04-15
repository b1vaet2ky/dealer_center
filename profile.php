<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

redirectIfNotLoggedIn();

$user = getUserById($_SESSION['user_id']);

// Получаем заявки пользователя
$orders_stmt = $pdo->prepare("
    SELECT o.*, c.model, c.price, b.name as brand_name 
    FROM orders o 
    JOIN cars c ON o.car_id = c.id 
    JOIN brands b ON c.brand_id = b.id 
    WHERE o.user_id = ? 
    ORDER BY o.order_date DESC
");
$orders_stmt->execute([$_SESSION['user_id']]);
$orders = $orders_stmt->fetchAll();

// Получаем тест-драйвы пользователя
$td_stmt = $pdo->prepare("
    SELECT td.*, c.model, b.name as brand_name 
    FROM test_drive td 
    JOIN cars c ON td.car_id = c.id 
    JOIN brands b ON c.brand_id = b.id 
    WHERE td.user_id = ? 
    ORDER BY td.preferred_date DESC
");
$td_stmt->execute([$_SESSION['user_id']]);
$test_drives = $td_stmt->fetchAll();

// Обновление профиля
$update_success = '';
$update_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    
    if (empty($full_name) || empty($phone)) {
        $update_error = 'Заполните все поля';
    } else {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
        if ($stmt->execute([$full_name, $phone, $_SESSION['user_id']])) {
            $_SESSION['user_name'] = $full_name;
            $update_success = 'Данные обновлены';
            $user = getUserById($_SESSION['user_id']);
        } else {
            $update_error = 'Ошибка обновления';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет - Дилерский центр</title>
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
                <a href="logout.php">Выход (<?= htmlspecialchars($_SESSION['user_name']) ?>)</a>
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <a href="admin/" class="admin-link">Админ-панель</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    
    <main>
        <div class="profile-container">
            <div class="profile-sidebar">
                <h3>Меню</h3>
                <ul>
                    <li><a href="#profile-data" class="active-tab">Мои данные</a></li>
                    <li><a href="#orders">Мои заявки на покупку</a></li>
                    <li><a href="#test-drives">Записи на тест-драйв</a></li>
                </ul>
            </div>
            
            <div class="profile-content">
                <section id="profile-data">
                    <h2>Мои данные</h2>
                    <?php if ($update_success): ?>
                        <div class="success"><?= htmlspecialchars($update_success) ?></div>
                    <?php endif; ?>
                    <?php if ($update_error): ?>
                        <div class="error"><?= htmlspecialchars($update_error) ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label>ФИО</label>
                            <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                            <small>Email нельзя изменить</small>
                        </div>
                        <div class="form-group">
                            <label>Телефон</label>
                            <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
                        </div>
                        <button type="submit" name="update_profile" class="sub-filter">Обновить данные</button>
                    </form>
                </section>
                
                <section id="orders">
                    <h2>Мои заявки на покупку</h2>
                    <?php if (count($orders) > 0): ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Автомобиль</th>
                                    <th>Цена</th>
                                    <th>Дата заявки</th>
                                    <th>Статус</th>
                                    <th>Комментарий</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($order['brand_name'] . ' ' . $order['model']) ?></td>
                                        <td><?= number_format($order['price'], 0, '', ' ') ?> ₽</td>
                                        <td><?= date('d.m.Y H:i', strtotime($order['order_date'])) ?></td>
                                        <td class="status-<?= $order['status'] ?>"><?= $order['status'] ?></td>
                                        <td><?= htmlspecialchars($order['comment'] ?: '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="margin-bottom: 20px;">У вас пока нет заявок на покупку</p>
                        <a href="cars.php" class="btn-small">Перейти в каталог</a>
                    <?php endif; ?>
                </section>
                
                <section id="test-drives">
                    <h2>Записи на тест-драйв</h2>
                    <?php if (count($test_drives) > 0): ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Автомобиль</th>
                                    <th>Дата</th>
                                    <th>Время</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($test_drives as $td): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($td['brand_name'] . ' ' . $td['model']) ?></td>
                                        <td><?= date('d.m.Y', strtotime($td['preferred_date'])) ?></td>
                                        <td><?= $td['preferred_time'] ?></td>
                                        <td class="status-<?= str_replace(' ', '_', $td['status']) ?>"><?= $td['status'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="margin-bottom: 20px;">У вас пока нет записей на тест-драйв</p>
                        <a href="cars.php" class="btn-small">Выбрать автомобиль</a>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; 2026 АвтоПлюс. Все права защищены</p>
    </footer>
    
    <script src="assets/main.js"></script>
</body>
</html>