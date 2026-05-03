<?php
session_start(); // Начинаем сессию для проверки пользователя

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Нет сессии — на логин
    exit();
}

// Подключаемся к базе данных
$connect = mysqli_connect("localhost", "root", "", "kursovaya");
mysqli_set_charset($connect, "utf8"); // Устанавливаем кодировку

// Получаем последние 10 мероприятий для слайдера
$sliderQuery = mysqli_query($connect, "SELECT Kartinka FROM kartochka ORDER BY Id_kartochki DESC LIMIT 10");

// Получаем все мероприятия с названием типа отдыха
$query = mysqli_query($connect, "
    SELECT kartochka.*, type_otd.Nazvanie as type_name
    FROM kartochka
    LEFT JOIN type_otd ON kartochka.id_type_otd = type_otd.id_type_otd
    ORDER BY kartochka.Id_kartochki DESC
");

// Получаем избранные мероприятия текущего пользователя
$favorites = [];
$favResult = mysqli_query($connect, "SELECT Id_kartochki FROM isbrannoe WHERE Id_user = " . $_SESSION['user_id']);
while ($row = mysqli_fetch_assoc($favResult)) {
    $favorites[] = $row['Id_kartochki']; // Сохраняем ID в массив
}

// Считаем количество избранных
$favorites_count = count($favorites);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Активный отдых в Ярославле — лучшие мероприятия, экскурсии и приключения">
    <meta name="keywords" content="активный отдых, Ярославль, мероприятия, экскурсии, спорт, туризм">
    <title>ЯрАктив | Личный кабинет</title>
    <!-- Подключаем стили Bootstrap и иконки -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
</head>
<body>

    <!-- Панель навигации -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index_auth.php">
                <img src="img/logo.png" alt="ЯрАктив">
                <span class="brand-text">ЯрАктив</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#events">Мероприятия</a></li>
                    <li class="nav-item"><a class="nav-link" href="#partners">Партнёры</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacts">Контакты</a></li>
                </ul>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fa fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        <?php if ($favorites_count > 0): ?>
                            <span class="badge bg-danger rounded-pill ms-1"><?php echo $favorites_count; ?></span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profil.php">
                            <i class="fa fa-id-card"></i> Мой профиль
                            <?php if ($favorites_count > 0): ?>
                                <span class="badge bg-danger rounded-pill ms-2"><?php echo $favorites_count; ?></span>
                            <?php endif; ?>
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">
                            <i class="fa fa-sign-out-alt"></i> Выйти
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Главный блок-герой -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span class="hero-badge">Добро пожаловать, <?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?>!</span>
                <h1>Открой Ярославль<br>по-новому</h1>
                <p>Эксклюзивные маршруты, профессиональные гиды<br>и яркие впечатления для настоящих искателей приключений</p>
                <div class="hero-buttons">
                    <a href="#events" class="btn btn-primary btn-lg">Выбрать мероприятие</a>
                    <a href="#about" class="btn btn-outline-light btn-lg">О проекте</a>
                </div>
            </div>
        </div>
        <!-- Волна внизу героя -->
        <div class="hero-wave">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
                <path fill="#F4F6F9" fill-opacity="1" d="M0,64L48,69.3C96,75,192,85,288,85.3C384,85,480,75,576,69.3C672,64,768,64,864,69.3C960,75,1056,85,1152,85.3C1248,85,1344,75,1392,69.3L1440,64L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
            </svg>
        </div>
    </section>

    <!-- Секция "О нас" -->
    <section id="about" class="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="section-tag">О нас</span>
                    <h2 class="section-title">Больше чем просто<br>активный отдых</h2>
                    <p class="about-text">ЯрАктив — это платформа, объединяющая лучшие места и мероприятия для активного отдыха в Ярославле и области. Мы тщательно отбираем партнёров и гарантируем качество услуг.</p>
                    <div class="about-stats">
                        <div class="stat">
                            <span class="stat-number">50+</span>
                            <span class="stat-label">Мероприятий</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">25+</span>
                            <span class="stat-label">Партнёров</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">3000+</span>
                            <span class="stat-label">Участников</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-image">
                        <img src="img/act.jpg" alt="Активный отдых в Ярославле">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Секция мероприятий -->
    <section id="events" class="events">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Мероприятия</span>
                <h2 class="section-title">Популярные активности</h2>
                <p class="section-subtitle">Выберите занятие по душе и добавьте в избранное</p>
            </div>
            <div class="row g-4">
                <?php if ($query && mysqli_num_rows($query) > 0): ?>
                    <?php while ($card = mysqli_fetch_assoc($query)): ?>
                        <?php $img64 = base64_encode($card['Kartinka']); // Кодируем картинку в base64 ?>
                        <?php $isLiked = in_array($card['Id_kartochki'], $favorites); // Проверяем в избранном ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="event-card">
                                <div class="event-card-image">
                                    <img src="data:image/jpeg;base64,<?= $img64 ?>" alt="<?= htmlspecialchars($card['Name']) ?>">
                                    <div class="event-card-badge"><?= htmlspecialchars($card['type_name'] ?? 'Активность') ?></div>
                                </div>
                                <div class="event-card-body">
                                    <h3 class="event-card-title"><?= htmlspecialchars($card['Name']) ?></h3>
                                    <p class="event-card-description"><?= htmlspecialchars(mb_substr($card['Komentari'], 0, 85)) ?>...</p>
                                    <div class="event-card-footer">
                                        <div class="event-card-price"><?= number_format($card['Price'], 0, '', ' ') ?> ₽</div>
                                        <button class="btn-like <?= $isLiked ? 'liked' : '' ?>" data-id="<?= $card['Id_kartochki'] ?>">
                                            <i class="fa-<?= $isLiked ? 'solid' : 'regular' ?> fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="fa-regular fa-calendar-xmark"></i>
                            <p>Пока нет активных мероприятий</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Секция галереи (слайдер) -->
    <section class="gallery">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Галерея</span>
                <h2 class="section-title">Вдохновляйтесь нашими<br>фотографиями</h2>
            </div>
        </div>
        <div id="mainSlider" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php 
                $i = 0; 
                mysqli_data_seek($sliderQuery, 0); // Сбрасываем указатель запроса
                while ($row = mysqli_fetch_assoc($sliderQuery)): ?>
                    <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="<?= $i ?>" class="<?= $i == 0 ? 'active' : '' ?>"></button>
                <?php $i++; endwhile; ?>
            </div>
            <div class="carousel-inner">
                <?php 
                mysqli_data_seek($sliderQuery, 0); // Снова сбрасываем указатель
                $active = "active";
                while ($img = mysqli_fetch_assoc($sliderQuery)):
                    $base64 = base64_encode($img['Kartinka']); ?>
                    <div class="carousel-item <?= $active ?>">
                        <img src="data:image/jpeg;base64,<?= $base64 ?>" class="d-block w-100 gallery-img" alt="Активный отдых">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Ярославль — город приключений</h5>
                            <p>Присоединяйтесь к нам!</p>
                        </div>
                    </div>
                <?php $active = ""; endwhile; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    <!-- Секция партнёров -->
    <section id="partners" class="partners">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Партнёры</span>
                <h2 class="section-title">Нам доверяют</h2>
                <p class="section-subtitle">Ведущие компании и организации региона</p>
            </div>
            <div class="partners-grid">
                <div class="partner-item">
                    <img src="img/vk.jpg" alt="VK">
                    <span>VK</span>
                </div>
                <div class="partner-item">
                    <img src="img/maxx.png" alt="Maxx">
                    <span>Maxx</span>
                </div>
                <div class="partner-item">
                    <img src="img/sber.jpg" alt="Сбер">
                    <span>Сбер</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Подвал сайта -->
    <footer id="contacts">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <img src="img/logo.png" alt="ЯрАктив">
                    <h3>ЯрАктив</h3>
                    <p>Активный отдых в Ярославле</p>
                </div>
                <div class="footer-links">
                    <div class="footer-column">
                        <h4>Информация</h4>
                        <ul>
                            <li><a href="#about">О нас</a></li>
                            <li><a href="#events">Мероприятия</a></li>
                            <li><a href="#partners">Партнёрам</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h4>Контакты</h4>
                        <ul>
                            <li><i class="fa fa-phone"></i> +7 (4852) 00-00-00</li>
                            <li><i class="fa fa-envelope"></i> info@yaractiv.ru</li>
                            <li><i class="fa fa-map-marker-alt"></i> г. Ярославль, ул. Чайковского, 55А</li>
                        </ul>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-vk"></i></a>
                            <a href="#"><i class="fab fa-telegram"></i></a>
                            <a href="#"><i class="fab fa-whatsapp"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2026 ЯрАктив. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script>
        // Эффект шапки при скролле
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Плавный скролл по якорным ссылкам
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Лайк через AJAX
        $('.btn-like').on('click', function() {
            const button = $(this);
            const cardId = button.data('id');
            const icon = button.find('i');
            const isLiked = button.hasClass('liked');
            
            $.ajax({
                url: 'toggle_favorite.php',
                method: 'POST',
                data: {
                    action: isLiked ? 'remove' : 'add',
                    card_id: cardId
                },
                success: function(response) {
                    response = response.trim();
                    if (response === 'added' || response === 'removed') {
                        button.toggleClass('liked');
                        if (button.hasClass('liked')) {
                            icon.removeClass('fa-regular').addClass('fa-solid');
                            showNotification('Добавлено в избранное', 'success');
                        } else {
                            icon.removeClass('fa-solid').addClass('fa-regular');
                            showNotification('Удалено из избранного', 'info');
                        }
                        updateFavoritesCount(); // Обновляем счётчик
                    } else if (response === 'exists') {
                        showNotification('Уже в избранном', 'info');
                    } else {
                        showNotification('Ошибка при выполнении действия', 'error');
                    }
                },
                error: function() {
                    showNotification('Произошла ошибка. Попробуйте позже.', 'error');
                }
            });
        });
        
        // Показываем всплывающее уведомление
        function showNotification(message, type) {
            const notification = $(`
                <div class="notification notification-${type}">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
                    <span>${message}</span>
                </div>
            `);
            $('body').append(notification);
            setTimeout(() => {
                notification.addClass('show');
                setTimeout(() => {
                    notification.removeClass('show');
                    setTimeout(() => notification.remove(), 300);
                }, 2500);
            }, 10);
        }
        
        // Обновляем счётчик избранных в шапке
        function updateFavoritesCount() {
            $.ajax({
                url: 'get_favorites_count.php',
                method: 'GET',
                success: function(count) {
                    const badge = $('.dropdown-toggle .badge');
                    const profileBadge = $('.dropdown-item[href="profil.php"] .badge');
                    
                    if (parseInt(count) > 0) {
                        if (badge.length) {
                            badge.text(count);
                        } else {
                            $('.dropdown-toggle').append(`<span class="badge bg-danger rounded-pill ms-1">${count}</span>`);
                        }
                        
                        if (profileBadge.length) {
                            profileBadge.text(count);
                        } else {
                            $('.dropdown-item[href="profil.php"]').append(`<span class="badge bg-danger rounded-pill ms-2">${count}</span>`);
                        }
                    } else {
                        badge.remove();
                        profileBadge.remove();
                    }
                }
            });
        }
        
        // Стили для всплывающих уведомлений
        const style = document.createElement('style');
        style.textContent = `
            .notification {
                position: fixed;
                bottom: 30px;
                right: 30px;
                background: white;
                padding: 14px 20px;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.15);
                display: flex;
                align-items: center;
                gap: 12px;
                z-index: 9999;
                transform: translateX(400px);
                transition: transform 0.3s ease;
                font-size: 14px;
                font-weight: 500;
            }
            .notification.show {
                transform: translateX(0);
            }
            .notification-success {
                border-left: 4px solid var(--success);
            }
            .notification-success i {
                color: var(--success);
            }
            .notification-error {
                border-left: 4px solid var(--danger);
            }
            .notification-error i {
                color: var(--danger);
            }
            .notification-info {
                border-left: 4px solid var(--primary);
            }
            .notification-info i {
                color: var(--primary);
            }
            @media (max-width: 576px) {
                .notification {
                    bottom: 20px;
                    right: 20px;
                    left: 20px;
                    transform: translateY(100px);
                }
                .notification.show {
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>