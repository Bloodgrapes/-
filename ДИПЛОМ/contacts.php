<?php require_once 'header.php'; ?>

<?php
$success = false;
$error = '';

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Пожалуйста, заполните все поля.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);
            $success = true;
        } catch (PDOException $e) {
            $error = 'Ошибка при отправке. Попробуйте позже.';
        }
    }
}

// Получаем контакты организации из БД (страница org)
$stmt = $pdo->prepare("SELECT content FROM pages WHERE page_key = 'org'");
$stmt->execute();
$orgInfo = $stmt->fetchColumn();
$orgInfo = $orgInfo ? nl2br(htmlspecialchars($orgInfo)) : 'Информация временно недоступна.';
?>

<section class="hero-mini">
    <div class="container">
        <h1>Контакты</h1>
        <p>Свяжитесь с нами любым удобным способом</p>
    </div>
</section>

<div class="container page-content">
    <div class="card-grid" style="margin-bottom: 40px;">
        <!-- Карточки контактов -->
        <div class="info-card" id="org">
            <i class="fas fa-building"></i>
            <h3>Контакты организации</h3>
            <p><?= $orgInfo ?></p>
            <a href="detail.php?page=org" class="btn-sm">Подробнее</a>
        </div>
        <div class="info-card" id="control">
            <i class="fas fa-balance-scale"></i>
            <h3>Контакты контролирующих организаций</h3>
            <p>Министерство науки и высшего образования РФ, Комитет общего и профессионального образования ЛО.</p>
            <a href="detail.php?page=control" class="btn-sm">Подробнее</a>
        </div>
        <div class="info-card" id="requisites">
            <i class="fas fa-file-invoice-dollar"></i>
            <h3>Реквизиты организации</h3>
            <p>ИНН 4705001234, КПП 470501001, ОГРН 1024701234567.</p>
            <a href="detail.php?page=requisites" class="btn-sm">Подробнее</a>
        </div>
    </div>

    <!-- Форма обратной связи -->
    <div class="info-card" style="max-width: 700px; margin: 0 auto;">
        <i class="fas fa-envelope"></i>
        <h3>Написать нам</h3>
        <?php if ($success): ?>
            <p style="color: green;">Сообщение успешно отправлено! Мы свяжемся с вами.</p>
        <?php elseif ($error): ?>
            <p style="color: red;"><?= $error ?></p>
        <?php endif; ?>
        <form method="post" action="">
            <input type="text" name="name" placeholder="Ваше имя" required style="width:100%; padding:12px; margin-bottom:15px; border-radius:30px; border:1px solid #ddd;">
            <input type="email" name="email" placeholder="Email" required style="width:100%; padding:12px; margin-bottom:15px; border-radius:30px; border:1px solid #ddd;">
            <textarea name="message" rows="5" placeholder="Сообщение" required style="width:100%; padding:12px; margin-bottom:15px; border-radius:20px; border:1px solid #ddd;"></textarea>
            <button type="submit" class="btn-sm" style="background: var(--teal-accent); color:white; border:none; cursor:pointer;">Отправить</button>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>