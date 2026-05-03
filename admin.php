<?php
session_start(); // Начинаем сессию для проверки админа

// Проверяем, залогинен ли администратор
if (!isset($_SESSION['admin'])) {
    header("Location: login.php"); // Нет доступа — на логин
    exit();
}

// Подключаемся к базе данных
$connect = mysqli_connect("localhost", "root", "", "kursovaya");
mysqli_set_charset($connect, "utf8"); // Устанавливаем кодировку

// Переменные для сообщений пользователю
$message = "";
$message_type = "success";

// Обработка GET-параметров с сообщениями
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'deleted') {
        $message = "Мероприятие успешно удалено";
        $message_type = "success";
    } elseif ($_GET['msg'] == 'updated') {
        $message = "Мероприятие успешно обновлено";
        $message_type = "success";
    } elseif ($_GET['msg'] == 'added') {
        $message = "Мероприятие успешно добавлено";
        $message_type = "success";
    } elseif ($_GET['msg'] == 'type_deleted') {
        $message = "Тип отдыха успешно удален";
        $message_type = "success";
    } elseif ($_GET['msg'] == 'error') {
        $message = "Произошла ошибка при удалении. Возможно, тип используется в мероприятиях";
        $message_type = "danger";
    }
}

// Добавление нового типа отдыха
if (isset($_POST['add_type'])) {
    $type = mysqli_real_escape_string($connect, trim($_POST['type_name']));
    if (!empty($type)) {
        mysqli_query($connect, "INSERT INTO type_otd (Nazvanie) VALUES ('$type')");
        $message = "Тип отдыха добавлен";
        $message_type = "success";
    } else {
        $message = "Название типа не может быть пустым";
        $message_type = "danger";
    }
}

// Удаление типа отдыха
if (isset($_POST['delete_type'])) {
    $type_id = (int)$_POST['type_id'];
    // Проверяем, есть ли мероприятия с таким типом
    $check = mysqli_query($connect, "SELECT * FROM kartochka WHERE id_type_otd = $type_id");
    if (mysqli_num_rows($check) > 0) {
        header("Location: admin.php?msg=error"); // Тип используется — ошибка
        exit();
    } else {
        mysqli_query($connect, "DELETE FROM type_otd WHERE id_type_otd = $type_id");
        header("Location: admin.php?msg=type_deleted");
        exit();
    }
}

// Добавление нового мероприятия
if (isset($_POST['add_card'])) {
    $name = mysqli_real_escape_string($connect, trim($_POST['name']));
    $comment = mysqli_real_escape_string($connect, trim($_POST['comment']));
    $type = (int)$_POST['type'];
    $price = (float)$_POST['price'];
    
    // Валидация полей
    if (empty($name) || empty($comment) || $type == 0 || $price <= 0) {
        $message = "Пожалуйста, заполните все поля корректно";
        $message_type = "danger";
    } elseif ($_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $imageData = file_get_contents($_FILES['image']['tmp_name']);
        $max_size = 10 * 1024 * 1024; // 10 МБ
        if (strlen($imageData) > $max_size) {
            $message = "Ошибка: файл слишком большой (максимум 10 МБ)";
            $message_type = "danger";
        } else {
            $imageData = mysqli_real_escape_string($connect, $imageData);
            $query = "INSERT INTO kartochka (Name, Komentari, id_type_otd, Price, Kartinka) 
                      VALUES ('$name', '$comment', $type, $price, '$imageData')";
            if (mysqli_query($connect, $query)) {
                header("Location: admin.php?msg=added");
                exit();
            } else {
                $message = "Ошибка БД: " . mysqli_error($connect);
                $message_type = "danger";
            }
        }
    } else {
        $message = "Пожалуйста, выберите изображение";
        $message_type = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Панель управления администратора ЯрАктив">
    <title>Админ-панель | ЯрАктив</title>
    <!-- Подключаем стили Bootstrap и иконки -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <style>
        /* Дополнительные стили для админки */
        .admin-page {
            background: var(--light);
            min-height: 100vh;
        }
        
        .admin-container {
            padding: 30px 0 60px;
        }
        
        .admin-header {
            margin-bottom: 30px;
        }
        
        .admin-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .admin-header p {
            color: var(--gray);
            font-size: 14px;
        }
        
        /* Карточки со статистикой */
        .admin-stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .stat-card {
            background: var(--white);
            border-radius: 16px;
            padding: 20px 24px;
            flex: 1;
            min-width: 180px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.04);
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .stat-card-icon {
            width: 48px;
            height: 48px;
            background: var(--primary-ultra-light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        
        .stat-card-icon i {
            font-size: 24px;
            color: var(--primary);
        }
        
        .stat-card-number {
            font-size: 32px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
        }
        
        .stat-card-label {
            font-size: 14px;
            color: var(--gray);
            margin-top: 4px;
        }
        
        /* Вкладки админки */
        .admin-tabs {
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .nav-tabs {
            border-bottom: 1px solid var(--gray-ultra-light);
            padding: 0 24px;
            background: var(--white);
        }
        
        .nav-tabs .nav-link {
            border: none;
            padding: 16px 24px;
            font-weight: 600;
            color: var(--gray);
            transition: all 0.2s ease;
            position: relative;
        }
        
        .nav-tabs .nav-link i {
            margin-right: 8px;
        }
        
        .nav-tabs .nav-link:hover {
            color: var(--primary);
            background: transparent;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--primary);
            background: transparent;
        }
        
        .nav-tabs .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary);
            border-radius: 3px 3px 0 0;
        }
        
        .tab-content {
            padding: 24px;
        }
        
        /* Карточки внутри админки */
        .admin-card {
            background: var(--white);
            border-radius: 20px;
            border: none;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .admin-card:hover {
            box-shadow: var(--shadow-md);
        }
        
        .admin-card-header {
            background: var(--white);
            border-bottom: 1px solid var(--gray-ultra-light);
            padding: 20px 24px;
        }
        
        .admin-card-header h5 {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
            color: var(--dark);
        }
        
        .admin-card-body {
            padding: 24px;
        }
        
        /* Стили форм */
        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: var(--gray-dark);
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 1.5px solid var(--gray-ultra-light);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 76, 58, 0.1);
        }
        
        /* Блоки типов отдыха */
        .type-item {
            background: var(--primary-ultra-light);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s ease;
        }
        
        .type-item:hover {
            transform: translateX(4px);
        }
        
        .type-name {
            font-weight: 600;
            color: var(--primary);
        }
        
        .type-actions {
            display: flex;
            gap: 8px;
        }
        
        /* Список мероприятий */
        .event-list-item {
            background: var(--white);
            border-radius: 16px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }
        
        .event-list-item:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }
        
        .event-image {
            height: 180px;
            object-fit: cover;
            width: 100%;
        }
        
        .event-info {
            padding: 20px;
        }
        
        .event-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .event-meta {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }
        
        .event-meta span {
            font-size: 12px;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .event-description {
            font-size: 13px;
            color: var(--gray);
            line-height: 1.5;
            margin-bottom: 16px;
        }
        
        /* Кнопки */
        .btn-icon {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 8px;
        }
        
        /* Уведомления */
        .alert-custom {
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }
        
        .alert-custom i {
            font-size: 18px;
        }
        
        .alert-custom.alert-success {
            background: #ECFDF5;
            border: 1px solid #D1FAE5;
            color: var(--success);
        }
        
        .alert-custom.alert-danger {
            background: #FEF3F2;
            border: 1px solid #FEE2E2;
            color: var(--danger);
        }
        
        /* Адаптация для телефонов */
        @media (max-width: 768px) {
            .admin-container {
                padding: 20px 0 40px;
            }
            .stat-card {
                min-width: calc(50% - 10px);
            }
            .nav-tabs {
                padding: 0 16px;
            }
            .nav-tabs .nav-link {
                padding: 12px 16px;
                font-size: 13px;
            }
            .tab-content {
                padding: 20px;
            }
            .admin-card-body {
                padding: 20px;
            }
        }
        
        @media (max-width: 576px) {
            .stat-card {
                min-width: 100%;
            }
            .admin-header h1 {
                font-size: 24px;
            }
            .event-meta {
                flex-direction: column;
                gap: 6px;
            }
        }
    </style>
</head>
<body class="admin-page">
    <!-- Навигационная панель админа -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="img/logo.png" alt="ЯрАктив">
                <span class="brand-text">ЯрАктив</span>
            </a>
            <div class="admin-nav">
                <span class="admin-badge">
                    <i class="fas fa-shield-alt"></i> Администратор
                </span>
                <a href="logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Выйти
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container admin-container">
        <!-- Заголовок страницы -->
        <div class="admin-header">
            <h1><i class="fas fa-crown"></i> Панель управления</h1>
            <p>Управление мероприятиями, типами отдыха и контентом сайта</p>
        </div>
        
        <!-- Блок статистики -->
        <div class="admin-stats">
            <?php
            $events_count = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM kartochka"))['count'];
            $types_count = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM type_otd"))['count'];
            $users_count = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM users"))['count'];
            ?>
            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-card-number"><?php echo $events_count; ?></div>
                <div class="stat-card-label">Мероприятий</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-tag"></i>
                </div>
                <div class="stat-card-number"><?php echo $types_count; ?></div>
                <div class="stat-card-label">Типов отдыха</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-card-number"><?php echo $users_count; ?></div>
                <div class="stat-card-label">Пользователей</div>
            </div>
        </div>
        
        <!-- Вывод сообщений пользователю -->
        <?php if ($message != ""): ?>
            <div class="alert-custom alert-<?php echo $message_type; ?>">
                <i class="fas <?php echo $message_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
        <?php endif; ?>
        
        <!-- Вкладки админки -->
        <div class="admin-tabs">
            <ul class="nav nav-tabs" id="adminTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="add-tab" data-bs-toggle="tab" data-bs-target="#add" type="button">
                        <i class="fas fa-plus-circle"></i> Добавить
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="types-tab" data-bs-toggle="tab" data-bs-target="#types" type="button">
                        <i class="fas fa-tags"></i> Типы отдыха
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="events-tab" data-bs-toggle="tab" data-bs-target="#events" type="button">
                        <i class="fas fa-list"></i> Все мероприятия
                    </button>
                </li>
            </ul>
            
            <div class="tab-content">
                <!-- Вкладка 1: Добавление контента -->
                <div class="tab-pane fade show active" id="add" role="tabpanel">
                    <div class="row g-4">
                        <!-- Форма добавления типа отдыха -->
                        <div class="col-md-5">
                            <div class="admin-card">
                                <div class="admin-card-header">
                                    <h5><i class="fas fa-plus-circle"></i> Добавить тип отдыха</h5>
                                </div>
                                <div class="admin-card-body">
                                    <form method="POST">
                                        <div class="mb-3">
                                            <label class="form-label">Название типа</label>
                                            <input type="text" name="type_name" class="form-control" placeholder="Например: Водный спорт" required>
                                        </div>
                                        <button class="btn btn-primary w-100" name="add_type">
                                            <i class="fas fa-save"></i> Добавить тип
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Форма добавления мероприятия -->
                        <div class="col-md-7">
                            <div class="admin-card">
                                <div class="admin-card-header">
                                    <h5><i class="fas fa-calendar-plus"></i> Создать мероприятие</h5>
                                </div>
                                <div class="admin-card-body">
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Название мероприятия</label>
                                                    <input type="text" name="name" class="form-control" placeholder="Введите название" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Тип отдыха</label>
                                                    <select name="type" class="form-select" required>
                                                        <option value="">Выберите тип</option>
                                                        <?php
                                                        $types = mysqli_query($connect, "SELECT * FROM type_otd ORDER BY Nazvanie");
                                                        while ($row = mysqli_fetch_assoc($types)) {
                                                            echo "<option value='" . $row['id_type_otd'] . "'>" . htmlspecialchars($row['Nazvanie']) . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Цена (₽)</label>
                                                    <input type="number" name="price" class="form-control" placeholder="0" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Изображение</label>
                                                    <input type="file" name="image" class="form-control" accept="image/*" required>
                                                    <small class="text-muted">Поддерживаются JPG, PNG. Макс. 10 МБ</small>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Описание</label>
                                                    <textarea name="comment" class="form-control" rows="4" placeholder="Подробное описание мероприятия" required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button class="btn btn-primary" name="add_card">
                                                <i class="fas fa-check"></i> Создать мероприятие
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Вкладка 2: Типы отдыха -->
                <div class="tab-pane fade" id="types" role="tabpanel">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h5><i class="fas fa-list"></i> Все типы отдыха</h5>
                        </div>
                        <div class="admin-card-body">
                            <div class="row">
                                <?php
                                $types = mysqli_query($connect, "SELECT * FROM type_otd ORDER BY Nazvanie");
                                if (mysqli_num_rows($types) > 0) {
                                    while ($row = mysqli_fetch_assoc($types)) {
                                ?>
                                        <div class="col-md-6 col-lg-4">
                                            <div class="type-item">
                                                <span class="type-name">
                                                    <i class="fas fa-tag"></i> <?php echo htmlspecialchars($row['Nazvanie']); ?>
                                                </span>
                                                <div class="type-actions">
                                                    <form method="POST" onsubmit="return confirm('Удалить этот тип отдыха?');">
                                                        <input type="hidden" name="type_id" value="<?php echo $row['id_type_otd']; ?>">
                                                        <button type="submit" name="delete_type" class="btn btn-sm btn-danger btn-icon">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                <?php
                                    }
                                } else {
                                    echo '<div class="col-12"><div class="text-center text-muted py-4">Нет созданных типов отдыха</div></div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Вкладка 3: Все мероприятия -->
                <div class="tab-pane fade" id="events" role="tabpanel">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h5><i class="fas fa-calendar-alt"></i> Все мероприятия</h5>
                        </div>
                        <div class="admin-card-body">
                            <?php
                            $query = mysqli_query($connect, "
                                SELECT kartochka.*, type_otd.Nazvanie as type_name
                                FROM kartochka
                                LEFT JOIN type_otd ON kartochka.id_type_otd = type_otd.id_type_otd
                                ORDER BY kartochka.Id_kartochki DESC
                            ");
                            
                            if (mysqli_num_rows($query) > 0) {
                                while ($card = mysqli_fetch_assoc($query)) {
                                    $image_base64 = base64_encode($card['Kartinka']);
                            ?>
                                    <div class="event-list-item">
                                        <div class="row g-0">
                                            <div class="col-md-3">
                                                <img src="data:image/jpeg;base64,<?php echo $image_base64; ?>" class="event-image" alt="<?php echo htmlspecialchars($card['Name']); ?>">
                                            </div>
                                            <div class="col-md-9">
                                                <div class="event-info">
                                                    <h4 class="event-title"><?php echo htmlspecialchars($card['Name']); ?></h4>
                                                    <div class="event-meta">
                                                        <span><i class="fas fa-tag"></i> <?php echo htmlspecialchars($card['type_name'] ?? 'Без типа'); ?></span>
                                                        <span><i class="fas fa-ruble-sign"></i> <?php echo number_format($card['Price'], 0, '', ' '); ?> ₽</span>
                                                        <span><i class="fas fa-calendar"></i> ID: <?php echo $card['Id_kartochki']; ?></span>
                                                    </div>
                                                    <p class="event-description">
                                                        <?php echo htmlspecialchars(mb_substr($card['Komentari'], 0, 120)); ?>...
                                                    </p>
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $card['Id_kartochki']; ?>">
                                                            <i class="fas fa-edit"></i> Редактировать
                                                        </button>
                                                        <form method="POST" action="admin_actions.php" onsubmit="return confirm('Вы уверены, что хотите удалить это мероприятие?');" style="display: inline;">
                                                            <input type="hidden" name="card_id" value="<?php echo $card['Id_kartochki']; ?>">
                                                            <button type="submit" name="delete_card" class="btn btn-sm btn-danger">
                                                                <i class="fas fa-trash"></i> Удалить
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Модальное окно редактирования мероприятия -->
                                    <div class="modal fade" id="editModal<?php echo $card['Id_kartochki']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-edit"></i> Редактировать: <?php echo htmlspecialchars($card['Name']); ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="admin_actions.php" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="card_id" value="<?php echo $card['Id_kartochki']; ?>">
                                                        
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Название</label>
                                                                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($card['Name']); ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Тип отдыха</label>
                                                                    <select name="type" class="form-select" required>
                                                                        <?php
                                                                        $types = mysqli_query($connect, "SELECT * FROM type_otd ORDER BY Nazvanie");
                                                                        while ($row = mysqli_fetch_assoc($types)) {
                                                                            $selected = ($row['id_type_otd'] == $card['id_type_otd']) ? 'selected' : '';
                                                                            echo "<option value='" . $row['id_type_otd'] . "' $selected>" . htmlspecialchars($row['Nazvanie']) . "</option>";
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Цена (₽)</label>
                                                                    <input type="number" name="price" class="form-control" value="<?php echo htmlspecialchars($card['Price']); ?>" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Текущее изображение</label>
                                                                    <div class="mb-2">
                                                                        <img src="data:image/jpeg;base64,<?php echo $image_base64; ?>" class="img-thumbnail" style="max-height: 120px;">
                                                                    </div>
                                                                    <label class="form-label">Новое изображение</label>
                                                                    <input type="file" name="image" class="form-control" accept="image/*">
                                                                    <small class="text-muted">Оставьте пустым, если не хотите менять</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Описание</label>
                                                            <textarea name="comment" class="form-control" rows="4" required><?php echo htmlspecialchars($card['Komentari']); ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                                        <button type="submit" name="update_card" class="btn btn-primary">
                                                            <i class="fas fa-save"></i> Сохранить изменения
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                            <?php 
                                }
                            } else {
                                echo '<div class="text-center text-muted py-5">Пока нет созданных мероприятий</div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Автоматическое скрытие уведомления через 5 секунд
        setTimeout(function() {
            const alert = document.querySelector('.alert-custom');
            if (alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 5000);
    </script>
</body>
</html>