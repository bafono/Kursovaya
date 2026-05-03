<?php
session_start(); // Начинаем сессию для авторизации

// Подключаемся к базе данных
$connect = mysqli_connect("localhost", "root", "", "kursovaya");
mysqli_set_charset($connect, "utf8"); // Устанавливаем кодировку

$message = ""; // Сообщение об ошибке
$error_type = ""; // Тип ошибки

// Обработка отправки формы входа
if (isset($_POST['login_btn'])) {
    $login = trim($_POST['login']); // Убираем лишние пробелы
    $password = trim($_POST['password']);
    
    // Защита от SQL-инъекций
    $login = mysqli_real_escape_string($connect, $login);
    $password = mysqli_real_escape_string($connect, $password);
    
    // Проверка на админа (хардкодные логин и пароль)
    if($login == "xxx" && $password == "111111"){
        $_SESSION['admin'] = true; // Ставим флаг админа
        header("Location: admin.php"); // Переходим в админку
        exit();
    }
    
    // Проверка в таблице users
    $query = mysqli_query($connect, "SELECT * FROM users WHERE Login='$login' AND Password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        // Сохраняем данные пользователя в сессию
        $_SESSION['user_id'] = $user['Id_user'];
        $_SESSION['user_login'] = $user['Login'];
        $_SESSION['user_name'] = $user['Familiya'] . ' ' . $user['Imya'];
        header("Location: index_auth.php"); // Переход в личный кабинет
        exit();
    } else {
        $message = "Неверный логин или пароль"; // Ошибка входа
        $error_type = "invalid";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="description" content="Вход в личный кабинет ЯрАктив">
    <title>Вход | ЯрАктив</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <style>
        /* Дополнительные стили только для страницы авторизации */
        .auth-page {
            background: linear-gradient(135deg, #E8F5E9 0%, #F4F6F9 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
        }
        
        .auth-container {
            display: flex;
            max-width: 1100px;
            width: 100%;
            background: var(--white);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
            transition: all 0.3s ease;
        }
        
        .auth-info {
            flex: 1;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 48px 40px;
            color: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .auth-info-icon {
            font-size: 64px;
            margin-bottom: 24px;
        }
        
        .auth-info h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.2;
        }
        
        .auth-info p {
            font-size: 16px;
            line-height: 1.6;
            opacity: 0.9;
            margin-bottom: 32px;
        }
        
        .auth-features {
            list-style: none;
            margin-top: 20px;
        }
        
        .auth-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        
        .auth-features li i {
            width: 24px;
            font-size: 18px;
        }
        
        .auth-form {
            flex: 1;
            padding: 48px 40px;
            background: var(--white);
        }
        
        .auth-form h3 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .auth-subtitle {
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 32px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-dark);
            margin-bottom: 8px;
        }
        
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            color: var(--gray-light);
            font-size: 16px;
            pointer-events: none;
            transition: all 0.2s ease;
        }
        
        .input-wrapper .form-control {
            width: 100%;
            padding: 14px 16px 14px 46px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            border: 1.5px solid var(--gray-ultra-light);
            border-radius: 12px;
            transition: all 0.2s ease;
            background: var(--white);
            color: var(--dark);
        }
        
        .input-wrapper .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 76, 58, 0.1);
        }
        
        .input-wrapper .form-control:focus + .input-icon {
            color: var(--primary);
        }
        
        .password-toggle {
            position: absolute;
            right: 16px;
            cursor: pointer;
            color: var(--gray-light);
            transition: color 0.2s ease;
            background: none;
            border: none;
            font-size: 16px;
        }
        
        .password-toggle:hover {
            color: var(--primary);
        }
        
        .btn-login {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 8px;
        }
        
        .btn-login:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--gray-ultra-light);
        }
        
        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }
        
        .auth-footer a:hover {
            color: var(--accent);
        }
        
        .alert-custom {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }
        
        .alert-custom i {
            font-size: 18px;
        }
        
        .alert-custom.alert-danger {
            background: #FEF3F2;
            border: 1px solid #FEE2E2;
            color: var(--danger);
        }
        
        /* Адаптация для планшетов */
        @media (max-width: 992px) {
            .auth-container {
                max-width: 600px;
            }
            .auth-info {
                display: none;
            }
            .auth-form {
                padding: 40px 32px;
            }
        }
        
        /* Адаптация для телефонов */
        @media (max-width: 576px) {
            .auth-wrapper {
                padding: 40px 16px;
            }
            .auth-form {
                padding: 32px 24px;
            }
            .auth-form h3 {
                font-size: 24px;
            }
            .input-wrapper .form-control {
                padding: 12px 16px 12px 42px;
                font-size: 14px;
            }
            .btn-login {
                padding: 12px;
                font-size: 15px;
            }
        }
        
        /* Адаптация для маленьких телефонов */
        @media (max-width: 380px) {
            .auth-form {
                padding: 24px 20px;
            }
            .auth-form h3 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body class="auth-page">
    <!-- Навигация без кнопки входа -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="img/logo.png" alt="ЯрАктив">
                <span class="brand-text">ЯрАктив</span>
            </a>
        </div>
    </nav>
    
    <div class="auth-wrapper">
        <div class="auth-container">
            <!-- Левая панель с информацией -->
            <div class="auth-info">
                <div class="auth-info-icon">
                    <i class="fas fa-mountain"></i>
                </div>
                <h2>Добро пожаловать!</h2>
                <p>Войдите в личный кабинет, чтобы бронировать мероприятия, получать скидки и следить за своими достижениями.</p>
                <ul class="auth-features">
                    <li><i class="fas fa-check-circle"></i> Эксклюзивные предложения</li>
                    <li><i class="fas fa-percent"></i> Скидки до 30%</li>
                    <li><i class="fas fa-calendar-alt"></i> Управление бронированиями</li>
                    <li><i class="fas fa-star"></i> Программа лояльности</li>
                </ul>
            </div>
            
            <!-- Правая панель с формой входа -->
            <div class="auth-form">
                <h3>Вход в аккаунт</h3>
                <p class="auth-subtitle">Введите свои данные для входа</p>
                
                <!-- Вывод сообщения об ошибке -->
                <?php if ($message != ""): ?>
                    <div class="alert-custom alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span><?php echo htmlspecialchars($message); ?></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label">Логин или Email</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" name="login" class="form-control" placeholder="Введите ваш логин" required value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Пароль</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Введите пароль" required>
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" name="login_btn" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Войти
                    </button>
                    
                    <div class="auth-footer">
                        <span>Нет аккаунта?</span>
                        <a href="registration.php">Зарегистрироваться</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Показать/скрыть пароль
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        
        if (togglePassword && password) {
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
        }
        
        // Автоматическое скрытие сообщения об ошибке через 5 секунд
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