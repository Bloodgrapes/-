<?php
require_once 'header.php';

// Если пользователь не авторизован – отправляем на главную
if (!$currentUser) {
    header('Location: index.php');
    exit;
}

// Если пользователь админ – возможно, тоже пустим, но лучше редирект
if ($currentUser['role'] === 'admin') {
    header('Location: admin.php');
    exit;
}
?>

<section class="hero-mini">
    <div class="container">
        <h1>Личный кабинет</h1>
        <p>Добро пожаловать, <?= htmlspecialchars($currentUser['name']) ?>!</p>
    </div>
</section>

<div class="container page-content">
    <div class="info-card" style="max-width: 700px; margin: 0 auto;">
        <i class="fas fa-user-circle" style="font-size: 4rem; color: var(--teal-accent);"></i>
        <h3>Ваши данные</h3>
        <p><strong>Имя:</strong> <?= htmlspecialchars($currentUser['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($currentUser['email']) ?></p>
        <p><strong>Роль:</strong> <?= $currentUser['role'] === 'admin' ? 'Администратор' : 'Пользователь' ?></p>
        <p><strong>Дата регистрации:</strong> <?= date('d.m.Y H:i', strtotime($currentUser['created_at'])) ?></p>
        
        <h3>Ваши действия</h3>
        <p>Здесь в будущем появятся ваши заявки, расписание, уведомления и т.д.</p>
        
        <a href="logout.php" class="btn-sm" style="background: #dc3545; margin-top: 20px;">Выйти из аккаунта</a>
    </div>
</div>

<?php require_once 'footer.php'; ?>