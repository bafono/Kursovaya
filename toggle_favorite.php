<?php
session_start(); // Начинаем сессию для проверки пользователя
header('Content-Type: text/plain'); // Отвечаем обычным текстом для AJAX

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    echo 'error'; // Не авторизован
    exit();
}

// Подключаемся к базе данных
$connect = mysqli_connect("localhost", "root", "", "kursovaya");
mysqli_set_charset($connect, "utf8"); // Устанавливаем кодировку

// Проверяем, переданы ли нужные параметры
if (!isset($_POST['card_id']) || !isset($_POST['action'])) {
    echo 'error'; // Не хватает данных
    exit();
}

$user_id = (int)$_SESSION['user_id']; // ID текущего пользователя
$card_id = (int)$_POST['card_id']; // ID мероприятия
$action = $_POST['action']; // Действие: add или remove

// Добавление в избранное
if ($action == 'add') {
    // Проверяем, нет ли уже такой записи
    $check = mysqli_query($connect, "SELECT * FROM isbrannoe WHERE Id_user = $user_id AND Id_kartochki = $card_id");
    if (mysqli_num_rows($check) == 0) {
        // Добавляем в таблицу избранного
        $result = mysqli_query($connect, "INSERT INTO isbrannoe (Id_user, Id_kartochki) VALUES ($user_id, $card_id)");
        if ($result) {
            echo 'added'; // Успешно добавлено
        } else {
            echo 'error'; // Ошибка базы данных
        }
    } else {
        echo 'exists'; // Уже есть в избранном
    }
} 
// Удаление из избранного
else if ($action == 'remove') {
    $result = mysqli_query($connect, "DELETE FROM isbrannoe WHERE Id_user = $user_id AND Id_kartochki = $card_id");
    if ($result) {
        echo 'removed'; // Успешно удалено
    } else {
        echo 'error'; // Ошибка базы данных
    }
} 
else {
    echo 'error'; // Неизвестное действие
}
?>