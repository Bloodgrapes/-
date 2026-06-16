<?php require_once 'header.php'; ?>
<?php
// Для демонстрации работы с БД: выведем количество записей в pages, относящихся к разделу "Об университете"
// (можно использовать page_key LIKE 'history%' и т.д., но упростим)
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM pages WHERE page_key IN ('history','structure','vacancies','basic-info','privacy','anticor')");
$cnt = $stmt->fetch(PDO::FETCH_ASSOC)['cnt'];
?>
<section class="hero-mini">
    <div class="container">
        <h1>Об университете</h1>
        <p>Традиции, инновации, превосходство (всего материалов: <?= $cnt ?>)</p>
    </div>
</section>

<div class="container page-content">
    <div class="card-grid">
        <?php
        $cards = [
            'history' => ['fa-scroll', 'История', 'Основан в 1945 году как учительский институт. С 1995 года – университет.'],
            'structure' => ['fa-building', 'Структура университета', '12 факультетов, 78 кафедр, 5 НИИ, технопарк, бизнес-инкубатор.'],
            'vacancies' => ['fa-briefcase', 'Вакансии', 'Преподаватели, научные сотрудники, административный персонал.'],
            'basic-info' => ['fa-info-circle', 'Основные сведения', 'Лицензия №1234 от 01.09.2015, аккредитация до 2030 года.'],
            'privacy' => ['fa-shield-alt', 'Политика обработки ПД', 'Обработка персональных данных в соответствии с ФЗ-152.'],
            'anticor' => ['fa-gavel', 'Противодействие коррупции', 'Телефон доверия: +7 (81371) 9-00-99.']
        ];
        foreach ($cards as $key => $card): ?>
        <div class="info-card">
            <i class="fas <?= $card[0] ?>"></i>
            <h3><?= $card[1] ?></h3>
            <p><?= $card[2] ?></p>
            <a href="detail.php?page=<?= $key ?>" class="btn-sm">Подробнее</a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>