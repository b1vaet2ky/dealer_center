<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

redirectIfNotAdmin();

// Обработка изменения статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $td_id = $_POST['td_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE test_drive SET status = ? WHERE id = ?");
    $stmt->execute([$status, $td_id]);
}

// Получаем все записи на тест-драйв
$test_drives = $pdo->query("
    SELECT td.*, c.model, b.name as brand_name, u.full_name, u.email, u.phone 
    FROM test_drive td 
    JOIN cars c ON td.car_id = c.id 
    JOIN brands b ON c.brand_id = b.id 
    JOIN users u ON td.user_id = u.id 
    ORDER BY td.preferred_date DESC, td.preferred_time DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Записи на тест-драйв - Админ-панель</title>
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
            <h2>Все записи на тест-драйв</h2>
            
            <?php if (count($test_drives) > 0): ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Клиент</th>
                            <th>Контакты</th>
                            <th>Автомобиль</th>
                            <th>Дата</th>
                            <th>Время</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($test_drives as $td): ?>
                            <tr>
                                <td><?= $td['id'] ?></td>
                                <td><?= htmlspecialchars($td['full_name']) ?></td>
                                <td>
                                    <?= htmlspecialchars($td['email']) ?><br>
                                    <?= htmlspecialchars($td['phone']) ?>
                                </td>
                                <td><?= htmlspecialchars($td['brand_name'] . ' ' . $td['model']) ?></td>
                                <td><?= date('d.m.Y', strtotime($td['preferred_date'])) ?></td>
                                <td><?= $td['preferred_time'] ?></td>
                                <td class="status-<?= str_replace(' ', '_', $td['status']) ?>"><?= $td['status'] ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="td_id" value="<?= $td['id'] ?>">
                                        <select name="status" onchange="this.form.submit()">
                                            <option value="новая" <?= $td['status'] == 'новая' ? 'selected' : '' ?>>Новая</option>
                                            <option value="подтверждена" <?= $td['status'] == 'подтверждена' ? 'selected' : '' ?>>Подтверждена</option>
                                            <option value="завершена" <?= $td['status'] == 'завершена' ? 'selected' : '' ?>>Завершена</option>
                                            <option value="отменена" <?= $td['status'] == 'отменена' ? 'selected' : '' ?>>Отменена</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Нет записей на тест-драйв</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>