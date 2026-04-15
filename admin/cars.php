<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

redirectIfNotAdmin();

// Обработка удаления
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: cars.php');
    exit;
}

// Обработка добавления/редактирования
$edit_car = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_car = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand_id = $_POST['brand_id'];
    $model = trim($_POST['model']);
    $year = $_POST['year'];
    $price = $_POST['price'];
    $engine_volume = $_POST['engine_volume'];
    $transmission = $_POST['transmission'];
    $image = trim($_POST['image']);
    $in_stock = isset($_POST['in_stock']) ? 1 : 0;
    
    if (isset($_POST['car_id']) && $_POST['car_id'] > 0) {
        // Обновление
        $stmt = $pdo->prepare("UPDATE cars SET brand_id = ?, model = ?, year = ?, price = ?, engine_volume = ?, transmission = ?, image = ?, in_stock = ? WHERE id = ?");
        $stmt->execute([$brand_id, $model, $year, $price, $engine_volume, $transmission, $image, $in_stock, $_POST['car_id']]);
    } else {
        // Добавление
        $stmt = $pdo->prepare("INSERT INTO cars (brand_id, model, year, price, engine_volume, transmission, image, in_stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$brand_id, $model, $year, $price, $engine_volume, $transmission, $image, $in_stock]);
    }
    header('Location: cars.php');
    exit;
}

// Получаем все автомобили
$cars = $pdo->query("
    SELECT c.*, b.name as brand_name 
    FROM cars c 
    JOIN brands b ON c.brand_id = b.id 
    ORDER BY b.name, c.model
")->fetchAll();

$brands = $pdo->query("SELECT * FROM brands ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление автомобилями - Админ-панель</title>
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
            <div class="admin-two-columns">
                <div class="admin-form-section">
                    <h3><?= $edit_car ? 'Редактировать автомобиль' : 'Добавить автомобиль' ?></h3>
                    <form method="POST">
                        <?php if ($edit_car): ?>
                            <input type="hidden" name="car_id" value="<?= $edit_car['id'] ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label>Марка</label>
                            <select name="brand_id" required>
                                <option value="">-- Выберите марку --</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?= $brand['id'] ?>" <?= ($edit_car && $edit_car['brand_id'] == $brand['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($brand['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Модель</label>
                            <input type="text" name="model" value="<?= $edit_car ? htmlspecialchars($edit_car['model']) : '' ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Год выпуска</label>
                            <input type="number" name="year" min="2000" max="2026" value="<?= $edit_car ? $edit_car['year'] : '2023' ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Цена (₽)</label>
                            <input type="number" name="price" step="1000" value="<?= $edit_car ? $edit_car['price'] : '' ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Объем двигателя (л)</label>
                            <input type="number" name="engine_volume" step="0.1" value="<?= $edit_car ? $edit_car['engine_volume'] : '1.6' ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Коробка передач</label>
                            <select name="transmission" required>
                                <option value="механическая" <?= ($edit_car && $edit_car['transmission'] == 'механическая') ? 'selected' : '' ?>>Механическая</option>
                                <option value="автоматическая" <?= ($edit_car && $edit_car['transmission'] == 'автоматическая') ? 'selected' : '' ?>>Автоматическая</option>
                                <option value="робот" <?= ($edit_car && $edit_car['transmission'] == 'робот') ? 'selected' : '' ?>>Робот</option>
                                <option value="вариатор" <?= ($edit_car && $edit_car['transmission'] == 'вариатор') ? 'selected' : '' ?>>Вариатор</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Название файла изображения</label>
                            <input type="text" name="image" value="<?= $edit_car ? htmlspecialchars($edit_car['image']) : 'car.jpg' ?>" required>
                            <small>Пример: camry.jpg (поместите файл в assets/images/)</small>
                        </div>
                        
                        <div class="form-group">
                            <label>
                                В наличии
                                <input type="checkbox" name="in_stock" <?= (!$edit_car || $edit_car['in_stock']) ? 'checked' : '' ?>>
                            </label>
                        </div>
                        
                        <button type="submit" class="sub-filter"><?= $edit_car ? 'Обновить' : 'Добавить' ?></button>
                        <?php if ($edit_car): ?>
                            <a href="cars.php" class="cancel-link">Отмена</a>
                        <?php endif; ?>
                    </form>
                </div>
                
                <div class="admin-list-section">
                    <h3>Список автомобилей</h3>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Марка</th>
                                <th>Модель</th>
                                <th>Год</th>
                                <th>Цена</th>
                                <th>В наличии</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cars as $car): ?>
                                <tr>
                                    <td><?= htmlspecialchars($car['brand_name']) ?></td>
                                    <td><?= htmlspecialchars($car['model']) ?></td>
                                    <td><?= $car['year'] ?></td>
                                    <td><?= number_format($car['price'], 0, '', ' ') ?> ₽</td>
                                    <td><?= $car['in_stock'] ? 'Да' : 'Нет' ?></td>
                                    <td>
                                        <a href="?edit=<?= $car['id'] ?>" class="btn-small">Изменить</a>
                                        <a href="?delete=<?= $car['id'] ?>" class="btn-small btn-danger" onclick="return confirm('Удалить автомобиль?')">Удалить</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>