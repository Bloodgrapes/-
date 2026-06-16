<?php require_once 'header.php'; ?>
<?php
// Получаем последние 3 новости из БД
$stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 3");
$newsList = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Статистику можно хранить в отдельной таблице или просто вывести статику, но для демонстрации работы с БД получим количество страниц в pages
$stmt = $pdo->query("SELECT COUNT(*) as total FROM pages");
$totalPages = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<section class="hero-section">
    <div class="hero-slideshow"></div>
    <div class="container hero-content">
        <h1>Гатчинский государственный университет<br>Твой старт в будущее</h1>
        <p>Инновации, наука, карьера — становись профессионалом вместе с нами.</p>
        <a href="detail.php?page=admission" class="btn">Поступить онлайн</a>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-number" data-target="8500">0</div><p>Студентов</p></div>
            <div class="stat-card"><div class="stat-number" data-target="120">0</div><p>Образовательных программ</p></div>
            <div class="stat-card"><div class="stat-number" data-target="45">0</div><p>Научных лабораторий</p></div>
            <div class="stat-card"><div class="stat-number" data-target="<?= $totalPages ?>">0</div><p>Страниц в базе</p></div>
        </div>
    </div>
</section>

<section style="padding: 60px 0; background: var(--light-gray);">
    <div class="container">
        <h2 class="page-title" style="text-align:center;">Главное</h2>
        <div class="card-grid">
            <?php foreach ($newsList as $news): ?>
                <div class="info-card">
                    <i class="fas fa-newspaper"></i>
                    <h3><?= date('d.m.Y', strtotime($news['created_at'])) ?></h3>
                    <p><?= htmlspecialchars($news['short_content']) ?></p>
                    <a href="#" class="btn-sm">Читать</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section style="padding: 60px 0;">
    <div class="container">
        <h2 class="page-title" style="text-align:center;">Фотогалерея</h2>
        <div class="gallery-grid">
            <div class="gallery-item"><img src="https://picsum.photos/id/20/400/300" alt="Фото 1"></div>
            <div class="gallery-item"><img src="https://picsum.photos/id/26/400/300" alt="Фото 2"></div>
            <div class="gallery-item"><img src="https://picsum.photos/id/28/400/300" alt="Фото 3"></div>
            <div class="gallery-item"><img src="https://picsum.photos/id/29/400/300" alt="Фото 4"></div>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>