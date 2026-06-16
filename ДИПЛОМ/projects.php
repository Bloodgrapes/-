<?php require_once 'header.php'; ?>
<?php
$cards = [
    'profkadry'        => ['fa-chalkboard', 'ПрофКадры47', 'Повышение квалификации для рабочих специальностей.'],
    'child-camp'       => ['fa-campground', 'Детский лагерь "Профессионал"', 'Смена для школьников 8-11 классов.'],
    'professionalitet' => ['fa-industry', 'Федеральный проект «Профессионалитет»', 'Кластер машиностроения.'],
    'heroes'           => ['fa-star-of-life', 'Герои Команды47', 'Патриотический проект.'],
    'studsreda'        => ['fa-comments', 'СтудСреда47', 'Площадка для обсуждения инициатив.'],
    'cert-center'      => ['fa-certificate', 'Центр выдачи сертификатов', 'Выдача сертификатов о ДПО.'],
    'career-center'    => ['fa-briefcase', 'Базовый центр карьеры', 'Трудоустройство, ярмарки вакансий.'],
    'service-learning' => ['fa-hand-holding-heart', 'Обучение служением', 'Социальные проекты.'],
    'method-center'    => ['fa-chalkboard-user', 'Региональный центр СПО', 'Повышение квалификации педагогов.'],
    'prof-accelerator' => ['fa-rocket', 'Проф-акселератор', 'Карьерный интенсив.']
];
?>
<section class="hero-mini">
    <div class="container">
        <h1>Проекты университета</h1>
        <p>Развитие, партнёрство, успех</p>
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