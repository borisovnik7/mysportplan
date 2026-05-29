<?php
// Данные в точности по инструкции преподавателя
$host = 'MySQL-5.7'; // ВАЖНО: именно так написано в твоем задании
$user = 'root';
$pass = '';
$db   = 'mysportplan'; // Твое название базы данных

// Подключение
$conn = mysqli_connect($host, $user, $pass, $db);

// Проверка
if(!$conn) {
    die('mysqli_connect error: ' . mysqli_connect_error());
}

// Установка кодировки (чтобы русский текст не ломался)
mysqli_set_charset($conn, "utf8mb4");
?>