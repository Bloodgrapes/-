<?php require_once 'header.php'; ?>
<?php
$cards = [
    'schedule'       => ['fa-calendar-alt', 'Расписание занятий', 'Электронное расписание в личном кабинете.'],
    'socialwork'     => ['fa-hands-helping', 'Отдел социально-воспитательной работы', 'Стипендии, матпомощь, психологическая поддержка.'],
    'departments'    => ['fa-chalkboard-user', 'Кафедры', '78 кафедр: математики, физики, экономики, программирования и др.'],
    'studentteams'   => ['fa-users', 'Движение студенческих отрядов', 'Стройотряды, педагогические, сервисные отряды.'],
    'military'       => ['fa-shield-alt', 'Воинский учет', 'Отсрочка от армии, военная кафедра.'],
    'career'         => ['fa-briefcase', 'Центр карьеры', 'Стажировки в Яндекс, Сбер, Росатом, ярмарки вакансий.'],
    'methodical'     => ['fa-book-open', 'Учебно-методический отдел', 'Выдача справок, зачётных книжек.'],
    'library'        => ['fa-library', 'Библиотека', 'Фонд > 1 млн книг, доступ к Scopus, Web of Science.'],
    'payment'        => ['fa-credit-card', 'Оплата обучения', 'Онлайн-оплата, рассрочка, материнский капитал.'],
    'studsovet'      => ['fa-comments', 'Студенческий совет', 'Представительство студентов, проекты, инициативы.'],
    'academicleave'  => ['fa-file-alt', 'Академический отпуск', 'По болезни, семейным обстоятельствам.'],
    'medical'        => ['fa-hospital-user', 'Медицинский центр', 'Осмотры, вакцинация, стоматология.'],
    'faculties'      => ['fa-university', 'Факультеты', 'ИТ, бизнеса, естественных наук, гуманитарный, инженерный.'],
    'legalclinic'    => ['fa-gavel', 'Юридическая клиника', 'Бесплатные консультации.'],
    'transfer'       => ['fa-exchange-alt', 'Восстановление и перевод', 'Перевод из других вузов, восстановление.']
];
?>
<section class="hero-mini">
    <div class="container">
        <h1>Студентам</h1>
        <p>Всё для комфортного обучения и развития</p>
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