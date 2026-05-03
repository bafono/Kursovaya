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

// Проверяем, отправлена ли форма на удаление
if (isset($_POST['remove_favorite'])) {
    $favorite_id = (int)$_POST['favorite_id']; // Приводим ID к числу
    // Удаляем запись из избранного
    mysqli_query($connect, "DELETE FROM isbrannoe WHERE Id_isbrannogo = $favorite_id");
}

// Возвращаемся обратно в профиль
header("Location: profile.php");
exit();
?>