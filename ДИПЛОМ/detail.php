<?php require_once 'header.php'; ?>
<?php
$pageKey = $_GET['page'] ?? 'history';
$stmt = $pdo->prepare("SELECT * FROM pages WHERE page_key = ?");
$stmt->execute([$pageKey]);
$page = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$page) {
    $page = [
        'title' => 'Страница не найдена',
        'content' => 'Запрашиваемая информация отсутствует.',
        'icon' => 'fas fa-exclamation-triangle'
    ];
}
?>
<section class="hero-mini">
    <div class="container">
        <h1><?= htmlspecialchars($page['title']) ?></h1>
        <p>Подробная информация</p>
    </div>
</section>

<div class="container page-content">
    <div class="info-card" style="max-width: 900px; margin: 0 auto;">
        <i class="<?= $page['icon'] ?>" style="font-size: 3rem; color: var(--teal-accent);"></i>
        <div style="margin-top: 20px;">
            <p style="font-size:1.2rem; line-height:1.6;"><?= nl2br(htmlspecialchars($page['content'])) ?></p>
        </div>
        <a href="javascript:history.back()" class="btn-sm" style="margin-top: 30px;">← Назад</a>
    </div>
</div>

<?php require_once 'footer.php'; ?>