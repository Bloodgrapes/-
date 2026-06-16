// Подсветка активного пункта меню
document.addEventListener('DOMContentLoaded', () => {
    const currentPage = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) link.classList.add('active');
    });
    updateAuthUI();
    createModals();
    initHeroSlideshow(); // новый вызов
});

// Анимация статистики (если есть на странице)
const statsSection = document.querySelector('.stats-section');
if (statsSection) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const numbers = entry.target.querySelectorAll('.stat-number');
                numbers.forEach(el => {
                    const target = parseInt(el.getAttribute('data-target'));
                    let current = 0;
                    const increment = target / 80;
                    const update = () => {
                        current += increment;
                        if (current < target) {
                            el.innerText = Math.floor(current);
                            requestAnimationFrame(update);
                        } else {
                            el.innerText = target;
                        }
                    };
                    update();
                });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });
    observer.observe(statsSection);
}

// Фотогалерея: модальное окно при клике на фото
const modal = document.createElement('div');
modal.className = 'modal';
modal.innerHTML = `<div class="modal-content"><span class="modal-close">&times;</span><img id="modalImage" style="width:100%; border-radius:16px;"></div>`;
document.body.appendChild(modal);
const modalImg = document.getElementById('modalImage');
const closeModal = document.querySelector('.modal-close');
document.querySelectorAll('.gallery-item img').forEach(img => {
    img.addEventListener('click', () => {
        modalImg.src = img.src;
        modal.classList.add('active');
    });
});
if (closeModal) {
    closeModal.addEventListener('click', () => modal.classList.remove('active'));
}
modal.addEventListener('click', (e) => {
    if (e.target === modal) modal.classList.remove('active');
});

// ========== AUTHENTICATION ==========
let currentUser = null;

function updateAuthUI() {
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    const userGreeting = document.querySelector('.user-greeting');
    const logoutBtn = document.getElementById('logoutBtn');
    
    const storedUser = localStorage.getItem('gatchina_user');
    if (storedUser) {
        currentUser = JSON.parse(storedUser);
        if (loginBtn) loginBtn.style.display = 'none';
        if (registerBtn) registerBtn.style.display = 'none';
        if (userGreeting) {
            userGreeting.style.display = 'block';
            userGreeting.innerHTML = `<i class="fas fa-user-circle"></i> ${currentUser.name}`;
        }
        if (logoutBtn) logoutBtn.style.display = 'block';
    } else {
        currentUser = null;
        if (loginBtn) loginBtn.style.display = 'block';
        if (registerBtn) registerBtn.style.display = 'block';
        if (userGreeting) userGreeting.style.display = 'none';
        if (logoutBtn) logoutBtn.style.display = 'none';
    }
}

function createModals() {
    // Login modal
    const loginModalHTML = `
        <div id="loginModal" class="modal">
            <div class="modal-content">
                <span class="modal-close">&times;</span>
                <h2>Вход в личный кабинет</h2>
                <form id="loginForm">
                    <input type="email" placeholder="Email" required>
                    <input type="password" placeholder="Пароль" required>
                    <button type="submit">Войти</button>
                </form>
                <div class="switch-modal">Нет аккаунта? <a id="switchToRegister">Зарегистрироваться</a></div>
            </div>
        </div>
    `;
    // Register modal
    const registerModalHTML = `
        <div id="registerModal" class="modal">
            <div class="modal-content">
                <span class="modal-close">&times;</span>
                <h2>Регистрация</h2>
                <form id="registerForm">
                    <input type="text" placeholder="Имя и фамилия" required>
                    <input type="email" placeholder="Email" required>
                    <input type="password" placeholder="Пароль" required>
                    <button type="submit">Зарегистрироваться</button>
                </form>
                <div class="switch-modal">Уже есть аккаунт? <a id="switchToLogin">Войти</a></div>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', loginModalHTML);
    document.body.insertAdjacentHTML('beforeend', registerModalHTML);
    
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    
    if (loginBtn) {
        loginBtn.addEventListener('click', () => loginModal.classList.add('active'));
    }
    if (registerBtn) {
        registerBtn.addEventListener('click', () => registerModal.classList.add('active'));
    }
    
    // Close modals
    document.querySelectorAll('.modal-close').forEach(close => {
        close.addEventListener('click', () => {
            loginModal.classList.remove('active');
            registerModal.classList.remove('active');
        });
    });
    window.addEventListener('click', (e) => {
        if (e.target === loginModal) loginModal.classList.remove('active');
        if (e.target === registerModal) registerModal.classList.remove('active');
    });
    
    // Switch between modals
    const switchToRegister = document.getElementById('switchToRegister');
    const switchToLogin = document.getElementById('switchToLogin');
    if (switchToRegister) {
        switchToRegister.addEventListener('click', () => {
            loginModal.classList.remove('active');
            registerModal.classList.add('active');
        });
    }
    if (switchToLogin) {
        switchToLogin.addEventListener('click', () => {
            registerModal.classList.remove('active');
            loginModal.classList.add('active');
        });
    }
    
    // Handle register
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const name = registerForm.querySelector('input[type="text"]').value;
            const email = registerForm.querySelector('input[type="email"]').value;
            const password = registerForm.querySelector('input[type="password"]').value;
            if (name && email && password) {
                const user = { name, email };
                localStorage.setItem('gatchina_user', JSON.stringify(user));
                updateAuthUI();
                registerModal.classList.remove('active');
                alert('Регистрация успешна!');
            } else {
                alert('Заполните все поля');
            }
        });
    }
    
    // Handle login
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = loginForm.querySelector('input[type="email"]').value;
            const password = loginForm.querySelector('input[type="password"]').value;
            const stored = localStorage.getItem('gatchina_user');
            if (stored) {
                const user = JSON.parse(stored);
                if (user.email === email) {
                    updateAuthUI();
                    loginModal.classList.remove('active');
                    alert('Добро пожаловать!');
                } else {
                    alert('Неверный email или пароль');
                }
            } else {
                alert('Сначала зарегистрируйтесь');
            }
        });
    }
    
    // Logout
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            localStorage.removeItem('gatchina_user');
            updateAuthUI();
            alert('Вы вышли из аккаунта');
        });
    }
}

// ========== Слайд-шоу на главной ==========
function initHeroSlideshow() {
    const slideshowContainer = document.querySelector('.hero-slideshow');
    if (!slideshowContainer) return;
    
    const images = [
        'images/slide1.jpg', // здание
        'images/slide2.jpg', // 
        'images/slide3.jpg', // 
        'images/slide4.jpg', // 
        'images/slide5.jpg', // 
        'images/slide6.jpg', // 
        'images/slide7.jpg',  // 
        'images/slide8.jpg',  // 
        'images/slide9.jpg',  // 
        'images/slide10.jpg'   // 
    ];
    
    // Создаём слайды
    images.forEach((src, index) => {
        const slide = document.createElement('div');
        slide.className = 'slide';
        if (index === 0) slide.classList.add('active');
        slide.style.backgroundImage = `url(${src})`;
        slideshowContainer.appendChild(slide);
    });
    
    let current = 0;
    const slides = document.querySelectorAll('.hero-slideshow .slide');
    
    setInterval(() => {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
    }, 3000);
}