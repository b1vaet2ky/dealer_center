<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

redirectIfNotAdmin();

// Получаем статистику
$stats = [];

// Количество пользователей
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
$stats['users'] = $stmt->fetch()['count'];

// Количество автомобилей
$stmt = $pdo->query("SELECT COUNT(*) as count FROM cars WHERE in_stock = 1");
$stats['cars'] = $stmt->fetch()['count'];

// Новые заявки на покупку
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'новая'");
$stats['new_orders'] = $stmt->fetch()['count'];

// Новые заявки на тест-драйв
$stmt = $pdo->query("SELECT COUNT(*) as count FROM test_drive WHERE status = 'новая'");
$stats['new_td'] = $stmt->fetch()['count'];

// Последние заявки
$recent_orders = $pdo->query("
    SELECT o.*, c.model, b.name as brand_name, u.full_name 
    FROM orders o 
    JOIN cars c ON o.car_id = c.id 
    JOIN brands b ON c.brand_id = b.id 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.order_date DESC 
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель - Дилерский центр</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="admin-page">
    <header>
        <div class="header-inner">
            <div class="logo">
                <h1>АвтоПлюс - Админ-панель</h1>
            </div>
            <nav>
                <a href="../index.php">На сайт</a>
                <a href="cars.php">Автомобили</a>
                <a href="orders.php">Заявки</a>
                <a href="test_drive.php">Тест-драйвы</a>
                <a href="../logout.php">Выход</a>
            </nav>
        </div>
    </header>
    
    <main>
        <div class="admin-container">
            <h2>Панель управления</h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?= $stats['users'] ?></div>
                    <div class="stat-label">Пользователей</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= $stats['cars'] ?></div>
                    <div class="stat-label">Автомобилей в наличии</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= $stats['new_orders'] ?></div>
                    <div class="stat-label">Новых заявок на покупку</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= $stats['new_td'] ?></div>
                    <div class="stat-label">Записей на тест-драйв</div>
                </div>
            </div>
            
            <div class="recent-section">
                <h3>Последние заявки на покупку</h3>
                <?php if (count($recent_orders) > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Клиент</th>
                                <th>Автомобиль</th>
                                <th>Дата</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td><?= htmlspecialchars($order['full_name']) ?></td>
                                    <td><?= htmlspecialchars($order['brand_name'] . ' ' . $order['model']) ?></td>
                                    <td><?= date('d.m.Y H:i', strtotime($order['order_date'])) ?></td>
                                    <td class="status-<?= $order['status'] ?>"><?= $order['status'] ?></td>
                                    <td>
                                        <a href="orders.php?id=<?= $order['id'] ?>" class="btn-small">Редактировать</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Нет заявок</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>