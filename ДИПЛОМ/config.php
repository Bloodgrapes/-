<?php
session_start();
$host = 'localhost';
$dbname = 'gatchina_university';
$user = 'root';     // измените под свои настройки
$pass = '';         // пароль MySQL

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

// Функция для получения текущего пользователя
function getCurrentUser($pdo) {
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    return null;
}

// Функция для получения настроек/контактов (можно расширить)
function getContactInfo($pdo) {
    $stmt = $pdo->query("SELECT * FROM pages WHERE page_key = 'org'");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>