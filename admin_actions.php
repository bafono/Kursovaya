<?php
session_start(); // Начинаем сессию для проверки входа

// Проверяем, авторизован ли администратор
if (!isset($_SESSION['admin'])) {
    header("Location: login.php"); // Нет прав — кидаем на логин
    exit();
}

// Подключаемся к базе данных
$connect = mysqli_connect("localhost", "root", "", "kursovaya");
mysqli_set_charset($connect, "utf8"); // Ставим кодировку UTF-8

// Функция для редиректа с сообщением
function redirectWithMessage($message, $type = 'success') {
    header("Location: admin.php?msg=" . $message . "&type=" . $type);
    exit();
}

// 1. Удаляем мероприятие по ID
if (isset($_POST['delete_card'])) {
    $id = (int)$_POST['card_id']; // Получаем ID и приводим к числу
    
    // Проверяем, существует ли такая карточка
    $check = mysqli_query($connect, "SELECT Id_kartochki FROM kartochka WHERE Id_kartochki = $id");
    if (mysqli_num_rows($check) == 0) {
        redirectWithMessage("Мероприятие не найдено", "error");
    }
    
    // Пробуем удалить запись
    if (mysqli_query($connect, "DELETE FROM kartochka WHERE Id_kartochki = $id")) {
        redirectWithMessage("deleted", "success");
    } else {
        redirectWithMessage("Ошибка при удалении", "error");
    }
}

// 2. Обновляем существующее мероприятие
if (isset($_POST['update_card'])) {
    $id = (int)$_POST['card_id'];
    $name = mysqli_real_escape_string($connect, trim($_POST['name']));
    $comment = mysqli_real_escape_string($connect, trim($_POST['comment']));
    $type = (int)$_POST['type'];
    $price = (float)$_POST['price'];
    
    // Проверяем корректность введённых данных
    $errors = [];
    if (empty($name)) $errors[] = "Название мероприятия не может быть пустым";
    if (empty($comment)) $errors[] = "Описание не может быть пустым";
    if ($type <= 0) $errors[] = "Выберите корректный тип отдыха";
    if ($price <= 0) $errors[] = "Цена должна быть больше 0";
    
    // Проверяем, существует ли мероприятие в базе
    $check = mysqli_query($connect, "SELECT Id_kartochki FROM kartochka WHERE Id_kartochki = $id");
    if (mysqli_num_rows($check) == 0) {
        $errors[] = "Мероприятие не найдено";
    }
    
    // Если есть ошибки — отправляем обратно с сообщением
    if (!empty($errors)) {
        $error_msg = urlencode(implode(", ", $errors));
        header("Location: admin.php?msg=" . $error_msg . "&type=error");
        exit();
    }
    
    // Если загружена новая картинка — обрабатываем её
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK && $_FILES['image']['size'] > 0) {
        $max_size = 10 * 1024 * 1024; // 10 МБ максимум
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['image']['type'];
        
        // Проверяем формат файла
        if (!in_array($file_type, $allowed_types)) {
            redirectWithMessage("Неподдерживаемый формат изображения. Используйте JPG, PNG, GIF или WEBP", "error");
        }
        
        // Проверяем размер файла
        if ($_FILES['image']['size'] > $max_size) {
            redirectWithMessage("Файл слишком большой. Максимальный размер 10 МБ", "error");
        }
        
        // Читаем картинку и экранируем для БД
        $imageData = file_get_contents($_FILES['image']['tmp_name']);
        $imageData = mysqli_real_escape_string($connect, $imageData);
        
        // Обновляем все поля вместе с картинкой
        $query = "UPDATE kartochka SET 
                  Name = '$name', 
                  Komentari = '$comment', 
                  id_type_otd = $type, 
                  Price = $price, 
                  Kartinka = '$imageData' 
                  WHERE Id_kartochki = $id";
    } else {
        // Обновляем без картинки
        $query = "UPDATE kartochka SET 
                  Name = '$name', 
                  Komentari = '$comment', 
                  id_type_otd = $type, 
                  Price = $price 
                  WHERE Id_kartochki = $id";
    }
    
    // Выполняем запрос
    if (mysqli_query($connect, $query)) {
        redirectWithMessage("updated", "success");
    } else {
        redirectWithMessage("Ошибка базы данных: " . urlencode(mysqli_error($connect)), "error");
    }
}

// 3. Добавляем новое мероприятие
if (isset($_POST['add_card_direct'])) {
    $name = mysqli_real_escape_string($connect, trim($_POST['name']));
    $comment = mysqli_real_escape_string($connect, trim($_POST['comment']));
    $type = (int)$_POST['type'];
    $price = (float)$_POST['price'];
    
    // Проверяем обязательные поля
    $errors = [];
    if (empty($name)) $errors[] = "Название мероприятия не может быть пустым";
    if (empty($comment)) $errors[] = "Описание не может быть пустым";
    if ($type <= 0) $errors[] = "Выберите корректный тип отдыха";
    if ($price <= 0) $errors[] = "Цена должна быть больше 0";
    if (!isset($_FILES['image']) || $_FILES['image']['error'] != UPLOAD_ERR_OK || $_FILES['image']['size'] == 0) {
        $errors[] = "Пожалуйста, выберите изображение";
    }
    
    if (!empty($errors)) {
        $error_msg = urlencode(implode(", ", $errors));
        header("Location: admin.php?msg=" . $error_msg . "&type=error");
        exit();
    }
    
    // Валидация картинки
    $max_size = 10 * 1024 * 1024;
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $_FILES['image']['type'];
    
    if (!in_array($file_type, $allowed_types)) {
        redirectWithMessage("Неподдерживаемый формат изображения", "error");
    }
    if ($_FILES['image']['size'] > $max_size) {
        redirectWithMessage("Файл слишком большой. Максимум 10 МБ", "error");
    }
    
    // Подготавливаем картинку для вставки
    $imageData = file_get_contents($_FILES['image']['tmp_name']);
    $imageData = mysqli_real_escape_string($connect, $imageData);
    
    // Добавляем новую запись в БД
    $query = "INSERT INTO kartochka (Name, Komentari, id_type_otd, Price, Kartinka) 
              VALUES ('$name', '$comment', $type, $price, '$imageData')";
    
    if (mysqli_query($connect, $query)) {
        redirectWithMessage("added", "success");
    } else {
        redirectWithMessage("Ошибка базы данных: " . urlencode(mysqli_error($connect)), "error");
    }
}

// 4. Удаляем тип отдыха
if (isset($_POST['delete_type'])) {
    $type_id = (int)$_POST['type_id'];
    
    // Существует ли такой тип?
    $check = mysqli_query($connect, "SELECT id_type_otd FROM type_otd WHERE id_type_otd = $type_id");
    if (mysqli_num_rows($check) == 0) {
        redirectWithMessage("Тип отдыха не найден", "error");
    }
    
    // Проверяем, используется ли тип в мероприятиях
    $usage_check = mysqli_query($connect, "SELECT COUNT(*) as count FROM kartochka WHERE id_type_otd = $type_id");
    $usage = mysqli_fetch_assoc($usage_check);
    
    if ($usage['count'] > 0) {
        redirectWithMessage("Невозможно удалить тип, так как он используется в " . $usage['count'] . " мероприятии(ях)", "error");
    }
    
    // Удаляем тип
    if (mysqli_query($connect, "DELETE FROM type_otd WHERE id_type_otd = $type_id")) {
        redirectWithMessage("type_deleted", "success");
    } else {
        redirectWithMessage("Ошибка при удалении типа", "error");
    }
}

// 5. Массовое удаление мероприятий
if (isset($_POST['bulk_action']) && isset($_POST['selected_ids'])) {
    $action = $_POST['bulk_action'];
    $selected_ids = $_POST['selected_ids'];
    
    if (empty($selected_ids)) {
        redirectWithMessage("Не выбрано ни одного мероприятия", "error");
    }
    
    $ids = implode(',', array_map('intval', $selected_ids));
    
    if ($action == 'delete_selected') {
        mysqli_query($connect, "DELETE FROM kartochka WHERE Id_kartochki IN ($ids)");
        redirectWithMessage("deleted", "success");
    }
}

// 6. Отдаём данные одного мероприятия для AJAX
if (isset($_GET['get_card_data'])) {
    $id = (int)$_GET['get_card_data'];
    $result = mysqli_query($connect, "SELECT * FROM kartochka WHERE Id_kartochki = $id");
    
    if ($row = mysqli_fetch_assoc($result)) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => [
                'id' => $row['Id_kartochki'],
                'name' => $row['Name'],
                'comment' => $row['Komentari'],
                'type_id' => $row['id_type_otd'],
                'price' => $row['Price'],
                'image_base64' => base64_encode($row['Kartinka'])
            ]
        ]);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Мероприятие не найдено']);
    }
    exit();
}

// 7. Переключаем статус мероприятия (вкл/выкл)
if (isset($_POST['toggle_status'])) {
    $id = (int)$_POST['card_id'];
    $current_status = (int)$_POST['current_status'];
    $new_status = $current_status == 1 ? 0 : 1;
    
    mysqli_query($connect, "UPDATE kartochka SET status = $new_status WHERE Id_kartochki = $id");
    redirectWithMessage("Статус мероприятия обновлен", "success");
}

// 8. Экспорт мероприятий в CSV файл
if (isset($_GET['export_csv'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="events_export_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Название', 'Описание', 'Тип', 'Цена']);
    
    $query = "SELECT kartochka.*, type_otd.Nazvanie as type_name 
              FROM kartochka 
              LEFT JOIN type_otd ON kartochka.id_type_otd = type_otd.id_type_otd";
    $result = mysqli_query($connect, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, [
            $row['Id_kartochki'],
            $row['Name'],
            $row['Komentari'],
            $row['type_name'],
            $row['Price']
        ]);
    }
    
    fclose($output);
    exit();
}

// Если ничего не подошло — просто кидаем в админку
header("Location: admin.php");
exit();
?>
