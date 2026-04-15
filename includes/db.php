<?php
require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]
    );
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Функция для выполнения запросов с параметрами
function query($sql, $params = []) {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Функция для получения одной строки
function fetchOne($sql, $params = []) {
    return query($sql, $params)->fetch();
}

// Функция для получения всех строк
function fetchAll($sql, $params = []) {
    return query($sql, $params)->fetchAll();
}

// Функция для получения количества строк
function rowCount($sql, $params = []) {
    return query($sql, $params)->rowCount();
}

// Функция для вставки данных
function insert($table, $data) {
    global $pdo;
    $fields = array_keys($data);
    $placeholders = ':' . implode(', :', $fields);
    $sql = "INSERT INTO $table (" . implode(',', $fields) . ") VALUES (" . $placeholders . ")";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    return $pdo->lastInsertId();
}

// Функция для обновления данных
function update($table, $data, $where, $whereParams = []) {
    global $pdo;
    $set = [];
    foreach ($data as $key => $value) {
        $set[] = "$key = :$key";
    }
    $sql = "UPDATE $table SET " . implode(', ', $set) . " WHERE $where";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_merge($data, $whereParams));
    return $stmt->rowCount();
}

// Функция для удаления данных
function delete($table, $where, $params = []) {
    global $pdo;
    $sql = "DELETE FROM $table WHERE $where";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

// Функция для экранирования (дополнительная защита)
function escape($string) {
    global $pdo;
    return substr($pdo->quote($string), 1, -1);
}

// Функция для получения последнего ID
function lastInsertId() {
    global $pdo;
    return $pdo->lastInsertId();
}

// Функция для начала транзакции
function beginTransaction() {
    global $pdo;
    return $pdo->beginTransaction();
}

// Функция для коммита транзакции
function commit() {
    global $pdo;
    return $pdo->commit();
}

// Функция для отката транзакции
function rollback() {
    global $pdo;
    return $pdo->rollBack();
}
?>