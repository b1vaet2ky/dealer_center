<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_data = [
        'full_name' => trim($_POST['full_name']),
        'email' => trim($_POST['email']),
        'phone' => trim($_POST['phone'])
    ];
    
    $full_name = $form_data['full_name'];
    $email = $form_data['email'];
    $phone = $form_data['phone'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $agree = isset($_POST['agree']) ? true : false;
    
    // Очистка телефона от лишних символов
    $phone_clean = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phone_clean) === 10) {
        $phone_clean = '7' . $phone_clean;
    }
    if (strlen($phone_clean) === 11 && substr($phone_clean, 0, 1) === '8') {
        $phone_clean = '7' . substr($phone_clean, 1);
    }
    
    // Валидация
    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        $error = 'Заполните все обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email адрес';
    } elseif (strlen($phone_clean) !== 11) {
        $error = 'Введите корректный номер телефона (11 цифр)';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать не менее 6 символов';
    } elseif ($password !== $confirm) {
        $error = 'Пароли не совпадают';
    } elseif (!$agree) {
        $error = 'Подтвердите согласие с условиями';
    } else {
        // Проверка существования email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким email уже зарегистрирован';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
            $stmt->execute(['+' . $phone_clean]);
            if ($stmt->fetch()) {
                $error = 'Пользователь с таким телефоном уже зарегистрирован';
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, 'client')");
                $phone_formatted = '+' . $phone_clean;
                
                if ($stmt->execute([$full_name, $email, $phone_formatted, $password])) {
                    $success = 'Регистрация успешно завершена! Теперь вы можете войти в личный кабинет.';
                    $form_data = [];
                } else {
                    $error = 'Ошибка при регистрации. Попробуйте позже';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - АвтоПлюс дилерский центр</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card register-card">
            <div class="auth-header">
                <a href="index.php" class="back-link">← На главную</a>
                <h1>Регистрация</h1>
                <p>Станьте клиентом АвтоПлюс</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <span class="error-icon"></span>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message">
                    <span class="success-icon"></span>
                    <?= htmlspecialchars($success) ?>
                    <p class="success-action"><a href="login.php" class="btn-success-link">Войти сейчас</a></p>
                </div>
            <?php else: ?>
                <form method="POST" class="auth-form" id="registerForm">
                    <div class="form-group">
                        <label for="full_name">ФИО *</label>
                        <div class="input-with-icon">
                            <span class="input-icon"></span>
                            <input type="text" id="full_name" name="full_name" placeholder="Иванов Иван Иванович" value="<?= htmlspecialchars($form_data['full_name'] ?? '') ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <div class="input-with-icon">
                            <span class="input-icon"></span>
                            <input type="email" id="email" name="email" placeholder="ivan@example.ru" value="<?= htmlspecialchars($form_data['email'] ?? '') ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Телефон *</label>
                        <div class="input-with-icon">
                            <span class="input-icon"></span>
                            <input type="tel" id="phone" name="phone" placeholder="+7 999 123-45-67" value="<?= htmlspecialchars($form_data['phone'] ?? '') ?>" required>
                        </div>
                        <small class="form-hint">Пример: +7 999 123-45-67 или 89991234567</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Пароль *</label>
                        <div class="input-with-icon">
                            <span class="input-icon"></span>
                            <input type="password" id="password" name="password" placeholder="Не менее 6 символов" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">👁️</button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Подтверждение пароля *</label>
                        <div class="input-with-icon">
                            <span class="input-icon"></span>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Повторите пароль" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">👁️</button>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="agree" required>
                            <span>Я принимаю условия пользовательского соглашения и политику конфиденциальности</span>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn-auth">Зарегистрироваться</button>
                </form>
                
                <div class="auth-footer">
                    <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        }
        
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = this.value.replace(/\D/g, '');
                if (value.length > 11) value = value.slice(0, 11);
                
                if (value.length === 11) {
                    let formatted = '';
                    if (value[0] === '7') {
                        formatted = '+7';
                        formatted += ' ' + value.slice(1, 4);
                        formatted += ' ' + value.slice(4, 7);
                        formatted += '-' + value.slice(7, 9);
                        formatted += '-' + value.slice(9, 11);
                        this.value = formatted;
                    } else if (value[0] === '8') {
                        formatted = '+7';
                        formatted += ' ' + value.slice(1, 4);
                        formatted += ' ' + value.slice(4, 7);
                        formatted += '-' + value.slice(7, 9);
                        formatted += '-' + value.slice(9, 11);
                        this.value = formatted;
                    }
                } else if (value.length === 10) {
                    let formatted = '+7';
                    formatted += ' ' + value.slice(0, 3);
                    formatted += ' ' + value.slice(3, 6);
                    formatted += '-' + value.slice(6, 8);
                    formatted += '-' + value.slice(8, 10);
                    this.value = formatted;
                }
            });
        }
    </script>
</body>
</html>