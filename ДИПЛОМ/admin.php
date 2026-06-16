<?php
require_once 'header.php';

// Если пользователь не авторизован или не админ – доступ запрещён
if (!$currentUser || $currentUser['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Получаем список пользователей (для демонстрации)
$stmt = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC LIMIT 10");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Получаем последние сообщения из формы обратной связи
$stmt = $pdo->query("SELECT id, name, email, message, submitted_at FROM contacts ORDER BY submitted_at DESC LIMIT 5");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero-mini">
    <div class="container">
        <h1>Панель управления администратора</h1>
        <p>Добро пожаловать, <?= htmlspecialchars($currentUser['name']) ?>!</p>
    </div>
</section>

<div class="container page-content">
    <div class="card-grid" style="margin-bottom: 40px;">
        <div class="info-card">
            <i class="fas fa-users"></i>
            <h3>Управление пользователями</h3>
            <p>Здесь можно редактировать или удалять учётные записи.</p>
            <a href="#" class="btn-sm">Редактировать (в разработке)</a>
        </div>
        <div class="info-card">
            <i class="fas fa-file-alt"></i>
            <h3>Управление контентом</h3>
            <p>Редактирование страниц, новостей, проектов.</p>
            <a href="#" class="btn-sm">Изменить (в разработке)</a>
        </div>
        <div class="info-card">
            <i class="fas fa-envelope"></i>
            <h3>Сообщения обратной связи</h3>
            <p>Просмотр и ответ на сообщения пользователей.</p>
            <a href="#" class="btn-sm">Посмотреть ниже</a>
        </div>
    </div>

    <!-- Список пользователей -->
    <div class="info-card" style="margin-bottom: 40px;">
        <i class="fas fa-user-friends"></i>
        <h3>Последние зарегистрированные пользователи</h3>
        <table style="width:100%; border-collapse: collapse;">
            <tr>
                <th>ID</th><th>Имя</th><th>Email</th><th>Роль</th><th>Дата регистрации</th>
            </tr>
            <?php foreach ($users as $user): ?>
            <tr style="border-bottom:1px solid #eee;">
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= $user['role'] ?></td>
                <td><?= date('d.m.Y H:i', strtotime($user['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- Сообщения обратной связи -->
    <div class="info-card">
        <i class="fas fa-comments"></i>
        <h3>Последние сообщения от пользователей</h3>
        <?php if (count($messages) > 0): ?>
            <table style="width:100%; border-collapse: collapse;">
                <tr><th>Имя</th><th>Email</th><th>Сообщение</th><th>Дата</th></tr>
                <?php foreach ($messages as $msg): ?>
                <tr style="border-bottom:1px solid #eee;">
                    <td><?= htmlspecialchars($msg['name']) ?></td>
                    <td><?= htmlspecialchars($msg['email']) ?></td>
                    <td><?= htmlspecialchars(mb_substr($msg['message'], 0, 80)) ?>…</td>
                    <td><?= date('d.m.Y H:i', strtotime($msg['submitted_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Сообщений пока нет.</p>
        <?php endif; ?>
    </div>

    <div style="margin-top: 40px; text-align: center;">
        <a href="logout.php" class="btn-sm" style="background: #dc3545;">Выйти из аккаунта</a>
    </div>
</div>

<?php require_once 'footer.php'; ?>