<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

redirectIfNotAdmin();

// Обработка изменения статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
}

// Получаем все заявки
$orders = $pdo->query("
    SELECT o.*, c.model, c.price, b.name as brand_name, u.full_name, u.email, u.phone 
    FROM orders o 
    JOIN cars c ON o.car_id = c.id 
    JOIN brands b ON c.brand_id = b.id 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.order_date DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заявки на покупку - Админ-панель</title>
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
            <h2>Все заявки на покупку</h2>
            
            <?php if (count($orders) > 0): ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Клиент</th>
                            <th>Контакты</th>
                            <th>Автомобиль</th>
                            <th>Цена</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th>Комментарий</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?= $order['id'] ?></td>
                                <td><?= htmlspecialchars($order['full_name']) ?></td>
                                <td>
                                    <?= htmlspecialchars($order['email']) ?><br>
                                    <?= htmlspecialchars($order['phone']) ?>
                                </td>
                                <td><?= htmlspecialchars($order['brand_name'] . ' ' . $order['model']) ?></td>
                                <td><?= number_format($order['price'], 0, '', ' ') ?> ₽</td>
                                <td><?= date('d.m.Y H:i', strtotime($order['order_date'])) ?></td>
                                <td class="status-<?= $order['status'] ?>"><?= $order['status'] ?></td>
                                <td><?= htmlspecialchars($order['comment'] ?: '-') ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <select name="status" onchange="this.form.submit()">
                                            <option value="новая" <?= $order['status'] == 'новая' ? 'selected' : '' ?>>Новая</option>
                                            <option value="в обработке" <?= $order['status'] == 'в обработке' ? 'selected' : '' ?>>В обработке</option>
                                            <option value="одобрена" <?= $order['status'] == 'одобрена' ? 'selected' : '' ?>>Одобрена</option>
                                            <option value="отклонена" <?= $order['status'] == 'отклонена' ? 'selected' : '' ?>>Отклонена</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Нет заявок на покупку</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>