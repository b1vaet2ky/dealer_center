<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dealer_center');

define('SITE_URL', 'http://localhost/dealer-center/');

// Настройки сайта
define('SITE_NAME', 'АвтоПлюс - Дилерский центр');
define('SITE_EMAIL', 'info@autoplus.ru');

date_default_timezone_set('Europe/Moscow');

define('ITEMS_PER_PAGE', 12);
define('MAX_FILE_SIZE', 5242880); 

// Корневая директория сайта
define('ROOT_PATH', dirname(__DIR__) . '/');
?>