<?php
session_start(); // Начинаем сессию для проверки пользователя
header('Content-Type: text/plain'); // Отвечаем обычным текстом (не HTML)

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    echo 'error: not logged in'; // Ошибка — не залогинен
    exit();
}

// Подключаемся к базе данных
$connect = mysqli_connect("localhost", "root", "", "kursovaya");
mysqli_set_charset($connect, "utf8"); // Устанавливаем кодировку

// Проверяем, передан ли ID избранного
if (isset($_POST['favorite_id'])) {
    $favorite_id = (int)$_POST['favorite_id']; // Приводим к числу
    
    // Проверяем, принадлежит ли запись текущему пользователю
    $check = mysqli_query($connect, "SELECT * FROM isbrannoe WHERE Id_isbrannogo = $favorite_id AND Id_user = " . $_SESSION['user_id']);
    if (mysqli_num_rows($check) > 0) {
        // Удаляем запись из избранного
        $result = mysqli_query($connect, "DELETE FROM isbrannoe WHERE Id_isbrannogo = $favorite_id");
        if ($result) {
            echo 'ok'; // Успешно удалено
        } else {
            echo 'error: ' . mysqli_error($connect); // Ошибка базы данных
        }
    } else {
        echo 'error: access denied'; // Чужая запись — нет доступа
    }
} else {
    echo 'error: no favorite_id'; // ID не передан
}
?>