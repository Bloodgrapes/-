<?php
require_once 'config.php';
$currentUser = getCurrentUser($pdo);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гатчинский государственный университет</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="container">
        <div class="header-top">
            <div class="header-left">
                <div class="contact-info">
                    <span><i class="fas fa-phone-alt"></i> +7 (81371) 9-XX-XX</span>
                    <span><i class="fas fa-envelope"></i> info@gatchinauniv.ru</span>
                </div>
            </div>
            <div class="logo">
                <i class="fas fa-landmark"></i>
                <span class="university-name">Гатчинский государственный университет</span>
            </div>
            <div class="header-right">
                <?php if ($currentUser): ?>
                    <div class="user-greeting"><i class="fas fa-user-circle"></i> <?= htmlspecialchars($currentUser['name']) ?></div>
                    <a href="logout.php" class="auth-btn logout-btn">Выйти</a>
                <?php else: ?>
                    <button class="auth-btn login-btn" onclick="showLoginModal()">Войти</button>
                    <button class="auth-btn register-btn" onclick="showRegisterModal()">Регистрация</button>
                <?php endif; ?>
            </div>
        </div>
        <nav class="main-nav">
            <ul>
                <li class="nav-item"><a href="index.php" class="nav-link <?= basename($_SERVER['SCRIPT_NAME']) == 'index.php' ? 'active' : '' ?>">Главная</a></li>
                <li class="nav-item"><a href="about.php" class="nav-link <?= basename($_SERVER['SCRIPT_NAME']) == 'about.php' ? 'active' : '' ?>">Об университете <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="detail.php?page=history"><i class="fas fa-scroll"></i> История</a>
                        <a href="detail.php?page=structure"><i class="fas fa-building"></i> Структура</a>
                        <a href="detail.php?page=vacancies"><i class="fas fa-briefcase"></i> Вакансии</a>
                        <a href="detail.php?page=basic-info"><i class="fas fa-info-circle"></i> Основные сведения</a>
                        <a href="detail.php?page=privacy"><i class="fas fa-shield-alt"></i> Политика ПД</a>
                        <a href="detail.php?page=anticor"><i class="fas fa-gavel"></i> Противодействие коррупции</a>
                    </div>
                </li>
                <li class="nav-item mega"><a href="applicants.php" class="nav-link <?= basename($_SERVER['SCRIPT_NAME']) == 'applicants.php' ? 'active' : '' ?>">Абитуриенту <i class="fas fa-chevron-down"></i></a>
                    <div class="mega-dropdown">
                        <div class="mega-col"><h4>Приёмная комиссия</h4><a href="detail.php?page=admission"><i class="fas fa-envelope-open-text"></i> Приёмная комиссия</a><a href="detail.php?page=masters"><i class="fas fa-graduation-cap"></i> Магистратура</a><a href="detail.php?page=target"><i class="fas fa-handshake"></i> Целевое обучение</a><a href="detail.php?page=specialties"><i class="fas fa-book"></i> Специальности</a></div>
                        <div class="mega-col"><h4>СПО & Аспирантура</h4><a href="detail.php?page=secondary"><i class="fas fa-school"></i> Среднее проф. образование</a><a href="detail.php?page=postgrad"><i class="fas fa-flask"></i> Аспирантура</a><a href="detail.php?page=paid"><i class="fas fa-ruble-sign"></i> Платное обучение</a><a href="detail.php?page=news"><i class="fas fa-newspaper"></i> Новости приёма</a></div>
                        <div class="mega-col"><h4>Бакалавриат</h4><a href="detail.php?page=bachelor"><i class="fas fa-user-graduate"></i> Бакалавриат</a><a href="detail.php?page=additional"><i class="fas fa-chalkboard-user"></i> Доп. образование</a><a href="detail.php?page=dormitory"><i class="fas fa-bed"></i> Общежитие</a></div>
                    </div>
                </li>
                <li class="nav-item mega"><a href="students.php" class="nav-link <?= basename($_SERVER['SCRIPT_NAME']) == 'students.php' ? 'active' : '' ?>">Студентам <i class="fas fa-chevron-down"></i></a>
                    <div class="mega-dropdown" style="width:850px;">
                        <div class="mega-col"><a href="detail.php?page=schedule"><i class="fas fa-calendar-alt"></i> Расписание</a><a href="detail.php?page=socialwork"><i class="fas fa-hands-helping"></i> Соц.-воспит. работа</a><a href="detail.php?page=departments"><i class="fas fa-chalkboard-user"></i> Кафедры</a><a href="detail.php?page=studentteams"><i class="fas fa-users"></i> Студотряды</a><a href="detail.php?page=military"><i class="fas fa-shield-alt"></i> Воинский учет</a></div>
                        <div class="mega-col"><a href="detail.php?page=career"><i class="fas fa-briefcase"></i> Центр карьеры</a><a href="detail.php?page=methodical"><i class="fas fa-book-open"></i> Учебно-метод. отдел</a><a href="detail.php?page=library"><i class="fas fa-library"></i> Библиотека</a><a href="detail.php?page=payment"><i class="fas fa-credit-card"></i> Оплата обучения</a><a href="detail.php?page=studsovet"><i class="fas fa-comments"></i> Студсовет</a></div>
                        <div class="mega-col"><a href="detail.php?page=academicleave"><i class="fas fa-file-alt"></i> Академотпуск</a><a href="detail.php?page=medical"><i class="fas fa-hospital-user"></i> Медцентр</a><a href="detail.php?page=faculties"><i class="fas fa-university"></i> Факультеты</a><a href="detail.php?page=legalclinic"><i class="fas fa-gavel"></i> Юрклиника</a><a href="detail.php?page=transfer"><i class="fas fa-exchange-alt"></i> Восстановление</a></div>
                    </div>
                </li>
                <li class="nav-item mega"><a href="science.php" class="nav-link <?= basename($_SERVER['SCRIPT_NAME']) == 'science.php' ? 'active' : '' ?>">Наука <i class="fas fa-chevron-down"></i></a>
                    <div class="mega-dropdown">
                        <div class="mega-col"><a href="detail.php?page=events"><i class="fas fa-chalkboard-user"></i> Научно-представительские мероприятия</a><a href="detail.php?page=projects_science"><i class="fas fa-trophy"></i> НИ проекты и конкурсы</a><a href="detail.php?page=student-science"><i class="fas fa-users"></i> Студ. научное сообщество</a></div>
                        <div class="mega-col"><a href="detail.php?page=periodicals"><i class="fas fa-newspaper"></i> Периодические издания</a><a href="detail.php?page=research-dept"><i class="fas fa-flask"></i> НИ отдел</a><a href="detail.php?page=academic-council"><i class="fas fa-users-between"></i> Ученый совет</a></div>
                    </div>
                </li>
                <li class="nav-item mega"><a href="projects.php" class="nav-link <?= basename($_SERVER['SCRIPT_NAME']) == 'projects.php' ? 'active' : '' ?>">Проекты <i class="fas fa-chevron-down"></i></a>
                    <div class="mega-dropdown" style="width:900px;">
                        <div class="mega-col"><a href="detail.php?page=profkadry"><i class="fas fa-chalkboard"></i> ПрофКадры47</a><a href="detail.php?page=child-camp"><i class="fas fa-campground"></i> Детский лагерь "Профессионал"</a><a href="detail.php?page=professionalitet"><i class="fas fa-industry"></i> Профессионалитет</a><a href="detail.php?page=heroes"><i class="fas fa-star-of-life"></i> Герои Команды47</a></div>
                        <div class="mega-col"><a href="detail.php?page=studsreda"><i class="fas fa-comments"></i> СтудСреда47</a><a href="detail.php?page=cert-center"><i class="fas fa-certificate"></i> Центр сертификатов</a><a href="detail.php?page=career-center"><i class="fas fa-briefcase"></i> Базовый центр карьеры</a><a href="detail.php?page=service-learning"><i class="fas fa-hand-holding-heart"></i> Обучение служением</a></div>
                        <div class="mega-col"><a href="detail.php?page=method-center"><i class="fas fa-chalkboard-user"></i> Региональный центр СПО</a><a href="detail.php?page=prof-accelerator"><i class="fas fa-rocket"></i> Проф-акселератор</a></div>
                    </div>
                </li>
                <li class="nav-item"><a href="contacts.php" class="nav-link <?= basename($_SERVER['SCRIPT_NAME']) == 'contacts.php' ? 'active' : '' ?>">Контакты <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="detail.php?page=org"><i class="fas fa-building"></i> Контакты организации</a>
                        <a href="detail.php?page=control"><i class="fas fa-balance-scale"></i> Контакты контролирующих органов</a>
                        <a href="detail.php?page=requisites"><i class="fas fa-file-invoice"></i> Реквизиты</a>
                    </div>
                </li>
            </ul>
        </nav>
    </div>
</header>

<!-- Модальные окна (логин/регистрация) -->
<script>
function showLoginModal() { document.getElementById('loginModal').style.display = 'flex'; }
function showRegisterModal() { document.getElementById('registerModal').style.display = 'flex'; }
function hideModals() {
    document.getElementById('loginModal').style.display = 'none';
    document.getElementById('registerModal').style.display = 'none';
}
</script>

<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="hideModals()">&times;</span>
        <h2>Вход в личный кабинет</h2>
        <form action="auth.php" method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <input type="hidden" name="action" value="login">
            <button type="submit">Войти</button>
        </form>
        <div class="switch-modal">Нет аккаунта? <a onclick="hideModals(); showRegisterModal()">Зарегистрироваться</a></div>
    </div>
</div>

<div id="registerModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="hideModals()">&times;</span>
        <h2>Регистрация</h2>
        <form action="auth.php" method="post">
            <input type="text" name="name" placeholder="Имя и фамилия" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <input type="hidden" name="action" value="register">
            <button type="submit">Зарегистрироваться</button>
        </form>
        <div class="switch-modal">Уже есть аккаунт? <a onclick="hideModals(); showLoginModal()">Войти</a></div>
    </div>
</div>

<style>
.modal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.85); z-index: 2000; align-items: center; justify-content: center; }
.modal-content { background: white; max-width: 450px; width: 90%; border-radius: 28px; padding: 32px; position: relative; }
.modal-close { position: absolute; top: 16px; right: 20px; font-size: 28px; cursor: pointer; }
.modal-content input { width: 100%; padding: 12px; margin-bottom: 16px; border: 1px solid #ddd; border-radius: 30px; }
.modal-content button { width: 100%; background: #2A9D8F; color: white; border: none; padding: 12px; border-radius: 40px; cursor: pointer; }
.switch-modal { text-align: center; margin-top: 16px; }
.switch-modal a { color: #2A9D8F; cursor: pointer; text-decoration: underline; }
</style>