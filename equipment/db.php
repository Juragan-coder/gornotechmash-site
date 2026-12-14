<?php
// Подключение к базе данных
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'equipment_orders');

function db_connect() {
$conn = new mysqli('localhost', 'root', '', 'equipment_orders');
    if ($conn->connect_error) {
        die('Ошибка подключения к базе данных');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
?>
