<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'register') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = 'Пользователь с таким email уже зарегистрирован';
            header('Location: index.php');
            exit;
        }
        
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'user')");
        $stmt->execute([$name, $email, $hashed]);
        
        $_SESSION['user_id'] = $pdo->lastInsertId();
        // После регистрации – в личный кабинет пользователя
        header('Location: cabinet.php');
        exit;
        
    } elseif ($action === 'login') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            // Перенаправление в зависимости от роли
            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: cabinet.php');
            }
        } else {
            $_SESSION['error'] = 'Неверный email или пароль';
            header('Location: index.php');
        }
        exit;
    }
}

header('Location: index.php');
?>