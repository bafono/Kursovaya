<?php
// Подключаемся к базе данных
$connect = mysqli_connect("localhost", "root", "", "kursovaya");
mysqli_set_charset($connect, "utf8"); // Устанавливаем кодировку

$message = ""; // Сообщение для пользователя
$error_type = ""; // Тип сообщения (success/error)
$form_data = []; // Массив для сохранения введённых данных

// Обработка отправки формы регистрации
if (isset($_POST['reg_btn'])) {
    $fam = trim($_POST['familiya']); // Фамилия
    $im = trim($_POST['imya']); // Имя
    $ot = trim($_POST['otchestvo']); // Отчество (необязательно)
    $login = trim($_POST['login']); // Логин
    $password = trim($_POST['password']); // Пароль
    
    // Сохраняем данные, чтобы при ошибке форма не очищалась
    $form_data = [
        'familiya' => $fam,
        'imya' => $im,
        'otchestvo' => $ot,
        'login' => $login
    ];
    
    // Проверяем корректность ввода
    $errors = [];
    
    if (strlen($login) < 3) {
        $errors[] = "Логин должен содержать минимум 3 символа";
    }
    
    if (strlen($password) < 4) {
        $errors[] = "Пароль должен содержать минимум 4 символа";
    }
    
    if (empty($fam) || empty($im)) {
        $errors[] = "Фамилия и имя обязательны для заполнения";
    }
    
    // Если ошибок нет — проверяем уникальность логина
    if (empty($errors)) {
        $check = mysqli_query($connect, "SELECT * FROM users WHERE Login='$login'");
        if (mysqli_num_rows($check) > 0) {
            $message = "Такой логин уже существует";
            $error_type = "error";
        } else {
            // Добавляем нового пользователя в базу
            mysqli_query($connect, "INSERT INTO users (Familiya, Imya, Otchestvo, Login, Password) VALUES('$fam','$im','$ot','$login','$password')");
            $message = "Регистрация успешна! Перенаправляем на вход...";
            $error_type = "success";
            echo '<meta http-equiv="refresh" content="2;url=login.php">'; // Редирект через 2 секунды
        }
    } else {
        $message = implode(", ", $errors);
        $error_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="description" content="Регистрация в ЯрАктив - создайте аккаунт для бронирования мероприятий">
    <title>Регистрация | ЯрАктив</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <style>
        /* Дополнительные стили для страницы регистрации */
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
            max-width: 1200px;
            width: 100%;
            background: var(--white);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
            transition: all 0.3s ease;
        }
        
        /* Левая информационная панель */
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
        
        /* Правая панель с формой */
        .auth-form {
            flex: 1.2;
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
        
        /* Два поля в одной строке */
        .form-row {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
        }
        
        .form-row .form-group {
            flex: 1;
            margin-bottom: 0;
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
        
        .form-label .required {
            color: var(--danger);
            margin-left: 4px;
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
        
        /* Ошибка в поле */
        .input-wrapper .form-control.error {
            border-color: var(--danger);
        }
        
        /* Кнопка показа пароля */
        .password-toggle {
            position: absolute;
            right: 16px;
            cursor: pointer;
            color: var(--gray-light);
            transition: color 0.2s ease;
            background: none;
            border: none;
            font-size: 16px;
            padding: 0;
        }
        
        .password-toggle:hover {
            color: var(--primary);
        }
        
        /* Индикатор сложности пароля */
        .password-strength {
            margin-top: 8px;
            font-size: 12px;
        }
        
        .strength-bar {
            height: 4px;
            background: var(--gray-ultra-light);
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
        }
        
        .strength-bar-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        
        .strength-bar-fill.weak { background: var(--danger); width: 25%; }
        .strength-bar-fill.medium { background: var(--warning); width: 50%; }
        .strength-bar-fill.strong { background: var(--success); width: 75%; }
        .strength-bar-fill.very-strong { background: var(--success); width: 100%; }
        
        /* Главная кнопка регистрации */
        .btn-register {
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
        
        .btn-register:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        /* Нижняя часть с ссылкой на вход */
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
        
        /* Уведомления */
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
        
        .alert-custom.alert-error {
            background: #FEF3F2;
            border: 1px solid #FEE2E2;
            color: var(--danger);
        }
        
        .alert-custom.alert-success {
            background: #ECFDF5;
            border: 1px solid #D1FAE5;
            color: var(--success);
        }
        
        /* Адаптация для планшетов */
        @media (max-width: 992px) {
            .auth-container {
                max-width: 650px;
            }
            .auth-info {
                display: none;
            }
            .auth-form {
                padding: 40px 32px;
            }
            .form-row {
                flex-direction: column;
                gap: 0;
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
            .btn-register {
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
            .form-group {
                margin-bottom: 18px;
            }
            .input-wrapper .form-control {
                padding: 10px 16px 10px 38px;
                font-size: 13px;
            }
            .input-icon {
                left: 12px;
                font-size: 14px;
            }
            .btn-register {
                padding: 10px;
                font-size: 14px;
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
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2>Присоединяйтесь!</h2>
                <p>Создайте аккаунт и получите доступ к лучшим мероприятиям Ярославля с эксклюзивными скидками.</p>
                <ul class="auth-features">
                    <li><i class="fas fa-ticket-alt"></i> Онлайн-бронирование</li>
                    <li><i class="fas fa-gift"></i> Бонусы за регистрацию</li>
                    <li><i class="fas fa-chart-line"></i> История посещений</li>
                    <li><i class="fas fa-headset"></i> Поддержка 24/7</li>
                </ul>
            </div>
            
            <!-- Правая панель с формой регистрации -->
            <div class="auth-form">
                <h3>Создать аккаунт</h3>
                <p class="auth-subtitle">Заполните форму для регистрации</p>
                
                <!-- Вывод сообщения об ошибке или успехе -->
                <?php if ($message != ""): ?>
                    <div class="alert-custom <?php echo $error_type == 'success' ? 'alert-success' : 'alert-error'; ?>">
                        <i class="fas <?php echo $error_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                        <span><?php echo htmlspecialchars($message); ?></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="registerForm">
                    <!-- Строка: Фамилия и Имя -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Фамилия <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" name="familiya" class="form-control" placeholder="Введите фамилию" required value="<?php echo htmlspecialchars($form_data['familiya'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Имя <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" name="imya" class="form-control" placeholder="Введите имя" required value="<?php echo htmlspecialchars($form_data['imya'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Поле Отчество (необязательное) -->
                    <div class="form-group">
                        <label class="form-label">Отчество</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" name="otchestvo" class="form-control" placeholder="Введите отчество (необязательно)" value="<?php echo htmlspecialchars($form_data['otchestvo'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <!-- Поле Логин -->
                    <div class="form-group">
                        <label class="form-label">Логин <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="text" name="login" class="form-control" placeholder="Придумайте логин" required value="<?php echo htmlspecialchars($form_data['login'] ?? ''); ?>">
                        </div>
                        <small class="password-strength" style="color: var(--gray);">Минимум 3 символа</small>
                    </div>
                    
                    <!-- Поле Пароль с индикатором сложности -->
                    <div class="form-group">
                        <label class="form-label">Пароль <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Придумайте пароль" required>
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <span id="strengthText">Надежность пароля</span>
                            <div class="strength-bar">
                                <div class="strength-bar-fill" id="strengthBar"></div>
                            </div>
                        </div>
                        <small style="color: var(--gray);">Минимум 4 символа</small>
                    </div>
                    
                    <button type="submit" name="reg_btn" class="btn-register">
                        <i class="fas fa-user-plus"></i> Зарегистрироваться
                    </button>
                    
                    <div class="auth-footer">
                        <span>Уже есть аккаунт?</span>
                        <a href="login.php">Войти</a>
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
        
        // Проверка сложности пароля в реальном времени
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                let message = '';
                
                // Подсчитываем силу пароля
                if (password.length >= 4) strength++;
                if (password.length >= 8) strength++;
                if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                if (password.match(/\d/)) strength++;
                if (password.match(/[^a-zA-Z\d]/)) strength++;
                
                // Меняем цвет и текст в зависимости от силы
                switch(strength) {
                    case 0:
                    case 1:
                        message = 'Слабый пароль';
                        strengthBar.className = 'strength-bar-fill weak';
                        break;
                    case 2:
                        message = 'Средний пароль';
                        strengthBar.className = 'strength-bar-fill medium';
                        break;
                    case 3:
                        message = 'Хороший пароль';
                        strengthBar.className = 'strength-bar-fill strong';
                        break;
                    case 4:
                    case 5:
                        message = 'Отличный пароль!';
                        strengthBar.className = 'strength-bar-fill very-strong';
                        break;
                }
                
                if (password.length === 0) {
                    message = 'Надежность пароля';
                    strengthBar.className = 'strength-bar-fill';
                    strengthBar.style.width = '0%';
                }
                
                strengthText.textContent = message;
            });
        }
        
        // Автоматическое скрытие сообщения об ошибке через 5 секунд
        setTimeout(function() {
            const alert = document.querySelector('.alert-custom:not(.alert-success)');
            if (alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 5000);
    </script>
</body>
</html>