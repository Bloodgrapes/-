<?php require_once 'header.php'; ?>
<?php
$cards = [
    'events'          => ['fa-chalkboard-user', 'Научно-представительские мероприятия', 'Конференции, форумы, симпозиумы.'],
    'projects_science'=> ['fa-trophy', 'НИ проекты и конкурсы', 'Гранты РФФИ, УМНИК, AI, биотехнологии.'],
    'student-science' => ['fa-users', 'Студенческое научное сообщество', '15 секций, студвесна науки.'],
    'periodicals'     => ['fa-newspaper', 'Периодические издания', 'Вестник ГТУ (ВАК), сборники "Шаг в науку".'],
    'research-dept'   => ['fa-flask', 'Научно-исследовательский отдел', 'Гранты, патенты, конференции.'],
    'academic-council'=> ['fa-users-between', 'Ученый совет', 'Заседания каждый последний четверг.']
];
?>
<section class="hero-mini">
    <div class="container">
        <h1>Наука и инновации</h1>
        <p>Открытия, которые меняют мир</p>
    </div>
</section>

<div class="container page-content">
    <div class="card-grid">
        <?php foreach ($cards as $key => $card): ?>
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