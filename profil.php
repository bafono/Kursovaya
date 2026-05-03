<?php
session_start(); // Начинаем сессию для проверки пользователя

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Нет доступа — на логин
    exit();
}

// Подключаемся к базе данных
$connect = mysqli_connect("localhost", "root", "", "kursovaya");
mysqli_set_charset($connect, "utf8"); // Устанавливаем кодировку

$user_id = $_SESSION['user_id']; // ID текущего пользователя

// Получаем данные пользователя
$userQuery = mysqli_query($connect, "SELECT * FROM users WHERE Id_user = $user_id");
$user = mysqli_fetch_assoc($userQuery);

// Получаем избранные мероприятия пользователя
$favQuery = mysqli_query($connect, "
    SELECT kartochka.*, type_otd.Nazvanie as type_name, isbrannoe.Id_isbrannogo
    FROM isbrannoe
    LEFT JOIN kartochka ON isbrannoe.Id_kartochki = kartochka.Id_kartochki
    LEFT JOIN type_otd ON kartochka.id_type_otd = type_otd.id_type_otd
    WHERE isbrannoe.Id_user = $user_id
    ORDER BY isbrannoe.Id_isbrannogo DESC
");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Личный кабинет пользователя ЯрАктив">
    <title>Мой профиль | ЯрАктив</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <style>
        /* Дополнительные стили для страницы профиля */
        .profile-page {
            background: var(--light);
            min-height: 100vh;
        }
        
        .profile-section {
            padding: 100px 0 60px;
        }
        
        .profile-card {
            background: var(--white);
            border-radius: 24px;
            border: none;
            box-shadow: var(--shadow-md);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .profile-card:hover {
            box-shadow: var(--shadow-lg);
        }
        
        .profile-avatar {
            background: linear-gradient(135deg, var(--primary-ultra-light), var(--gray-ultra-light));
            width: 120px;
            height: 120px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .profile-avatar i {
            font-size: 60px;
            color: var(--primary);
        }
        
        .profile-name {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .profile-login {
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .profile-stats {
            display: flex;
            justify-content: space-around;
            padding: 20px 0;
            border-top: 1px solid var(--gray-ultra-light);
            border-bottom: 1px solid var(--gray-ultra-light);
            margin: 20px 0;
        }
        
        .profile-stat {
            text-align: center;
        }
        
        .profile-stat-number {
            display: block;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }
        
        .profile-stat-label {
            font-size: 12px;
            color: var(--gray);
        }
        
        .favorite-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .favorite-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }
        
        .favorite-image {
            height: 180px;
            object-fit: cover;
            width: 100%;
        }
        
        .favorite-body {
            padding: 16px;
            flex: 1;
        }
        
        .favorite-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .favorite-description {
            font-size: 13px;
            color: var(--gray);
            margin-bottom: 12px;
            line-height: 1.5;
        }
        
        .favorite-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .favorite-type {
            background: var(--primary-ultra-light);
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .favorite-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
        }
        
        .btn-remove-fav {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .empty-favorites {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-favorites i {
            font-size: 64px;
            color: var(--gray-light);
            margin-bottom: 20px;
        }
        
        .empty-favorites p {
            color: var(--gray);
            margin-bottom: 20px;
        }
        
        /* Адаптация для планшетов */
        @media (max-width: 768px) {
            .profile-section {
                padding: 80px 0 40px;
            }
            .profile-name {
                font-size: 20px;
            }
            .favorite-image {
                height: 150px;
            }
        }
    </style>
</head>
<body class="profile-page">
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
                    <li class="nav-item"><a class="nav-link" href="index_auth.php#events">Мероприятия</a></li>
                    <li class="nav-item"><a class="nav-link" href="index_auth.php#partners">Партнёры</a></li>
                    <li class="nav-item"><a class="nav-link" href="index_auth.php#contacts">Контакты</a></li>
                </ul>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fa fa-user"></i> <?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item active" href="profil.php">
                            <i class="fa fa-id-card"></i> Мой профиль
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

    <!-- Секция профиля -->
    <section class="profile-section">
        <div class="container">
            <div class="row g-4">
                <!-- Колонка с информацией о пользователе -->
                <div class="col-lg-4">
                    <div class="profile-card">
                        <div class="card-body p-4 text-center">
                            <div class="profile-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h3 class="profile-name"><?php echo htmlspecialchars($user['Familiya'] . ' ' . $user['Imya']); ?></h3>
                            <p class="profile-login">
                                <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['Login']); ?>
                            </p>
                            <?php if (!empty($user['Otchestvo'])): ?>
                                <p class="profile-login">
                                    <i class="fas fa-user-tag"></i> <?php echo htmlspecialchars($user['Otchestvo']); ?>
                                </p>
                            <?php endif; ?>
                            
                            <div class="profile-stats">
                                <div class="profile-stat">
                                    <span class="profile-stat-number"><?php echo mysqli_num_rows($favQuery); ?></span>
                                    <span class="profile-stat-label">Избранных</span>
                                </div>
                                <div class="profile-stat">
                                    <span class="profile-stat-number">0</span>
                                    <span class="profile-stat-label">Бронирований</span>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="index_auth.php" class="btn btn-primary">
                                    <i class="fas fa-home"></i> На главную
                                </a>
                                <a href="logout.php" class="btn btn-outline-danger">
                                    <i class="fas fa-sign-out-alt"></i> Выйти
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Колонка с избранными мероприятиями -->
                <div class="col-lg-8">
                    <div class="profile-card">
                        <div class="card-header bg-transparent border-0 pt-4 px-4">
                            <h4 class="mb-0">
                                <i class="fas fa-heart text-danger me-2"></i>
                                Мои избранные мероприятия
                                <span class="badge bg-primary ms-2" id="favoritesCount"><?php echo mysqli_num_rows($favQuery); ?></span>
                            </h4>
                        </div>
                        <div class="card-body p-4">
                            <?php if (mysqli_num_rows($favQuery) > 0): ?>
                                <div class="row g-3" id="favoritesContainer">
                                    <?php while ($fav = mysqli_fetch_assoc($favQuery)): ?>
                                        <?php $img64 = base64_encode($fav['Kartinka']); // Кодируем картинку ?>
                                        <div class="col-md-6 favorite-item" data-id="<?php echo $fav['Id_isbrannogo']; ?>" data-card-id="<?php echo $fav['Id_kartochki']; ?>">
                                            <div class="favorite-card">
                                                <img src="data:image/jpeg;base64,<?php echo $img64; ?>" class="favorite-image" alt="<?php echo htmlspecialchars($fav['Name']); ?>">
                                                <div class="favorite-body">
                                                    <h5 class="favorite-title"><?php echo htmlspecialchars($fav['Name']); ?></h5>
                                                    <p class="favorite-description">
                                                        <?php echo htmlspecialchars(mb_substr($fav['Komentari'], 0, 80)); ?>...
                                                    </p>
                                                    <div class="favorite-meta">
                                                        <span class="favorite-type">
                                                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($fav['type_name'] ?? 'Активность'); ?>
                                                        </span>
                                                        <span class="favorite-price"><?php echo number_format($fav['Price'], 0, '', ' '); ?> ₽</span>
                                                    </div>
                                                    <button class="btn btn-outline-danger btn-remove-fav remove-fav-btn" data-id="<?php echo $fav['Id_isbrannogo']; ?>" data-card-id="<?php echo $fav['Id_kartochki']; ?>">
                                                        <i class="fas fa-trash-alt"></i> Удалить из избранного
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-favorites">
                                    <i class="fas fa-heart-broken"></i>
                                    <p>У вас пока нет избранных мероприятий</p>
                                    <a href="index_auth.php#events" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Найти мероприятия
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Подвал сайта -->
    <footer>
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
                            <li><a href="index_auth.php#about">О нас</a></li>
                            <li><a href="index_auth.php#events">Мероприятия</a></li>
                            <li><a href="index_auth.php#partners">Партнёрам</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h4>Помощь</h4>
                        <ul>
                            <li><a href="#">Частые вопросы</a></li>
                            <li><a href="#">Политика конфиденциальности</a></li>
                            <li><a href="#">Пользовательское соглашение</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h4>Контакты</h4>
                        <ul>
                            <li><i class="fa fa-phone"></i> +7 (4852) 00-00-00</li>
                            <li><i class="fa fa-envelope"></i> info@yaractiv.ru</li>
                            <li><i class="fa fa-map-marker-alt"></i> г. Ярославль, ул. Свободы, 10</li>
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
    $(document).ready(function() {
        // Удаление из избранного по нажатию кнопки
        $('.remove-fav-btn').click(function() {
            var btn = $(this);
            var favoriteId = btn.data('id');
            var cardId = btn.data('card-id');
            var favoriteItem = btn.closest('.favorite-item');
            
            // Подтверждение перед удалением
            if (confirm('Удалить это мероприятие из избранного?')) {
                // Анимация загрузки на кнопке
                btn.html('<i class="fas fa-spinner fa-spin"></i> Удаление...');
                btn.prop('disabled', true);
                
                $.ajax({
                    url: 'remove_favorite_ajax.php',
                    type: 'POST',
                    data: { favorite_id: favoriteId },
                    dataType: 'text',
                    success: function(response) {
                        response = response.trim();
                        if (response === 'ok') {
                            // Анимация исчезновения элемента
                            favoriteItem.fadeOut(300, function() {
                                $(this).remove();
                                
                                // Обновляем счётчик избранных
                                var remainingItems = $('.favorite-item').length;
                                $('#favoritesCount').text(remainingItems);
                                
                                // Если избранных не осталось — перезагружаем страницу
                                if (remainingItems === 0) {
                                    location.reload();
                                }
                                
                                // Показываем уведомление об успехе
                                showNotification('Мероприятие удалено из избранного', 'success');
                            });
                        } else if (response === 'error: access denied') {
                            showNotification('Ошибка доступа', 'error');
                            btn.html('<i class="fas fa-trash-alt"></i> Удалить из избранного');
                            btn.prop('disabled', false);
                        } else {
                            showNotification('Ошибка при удалении: ' + response, 'error');
                            btn.html('<i class="fas fa-trash-alt"></i> Удалить из избранного');
                            btn.prop('disabled', false);
                        }
                    },
                    error: function(xhr, status, error) {
                        showNotification('Ошибка соединения с сервером', 'error');
                        btn.html('<i class="fas fa-trash-alt"></i> Удалить из избранного');
                        btn.prop('disabled', false);
                    }
                });
            }
        });
        
        // Функция показа всплывающего уведомления
        function showNotification(message, type) {
            $('.notification').remove(); // Убираем старые уведомления
            
            var notification = $(`
                <div class="notification notification-${type}">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                    <span>${message}</span>
                </div>
            `);
            $('body').append(notification);
            setTimeout(function() {
                notification.addClass('show');
                setTimeout(function() {
                    notification.removeClass('show');
                    setTimeout(function() {
                        notification.remove();
                    }, 300);
                }, 2500);
            }, 10);
        }
    });
    </script>
</body>
</html>