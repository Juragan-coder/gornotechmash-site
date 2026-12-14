<?php
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

// Читаем данные заявки
$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    echo json_encode(['error' => 'Некорректные данные']);
    exit;
}

$itemId = (int)($data['item_id'] ?? 0);
$qty    = (int)($data['qty'] ?? 0);
$name   = trim($data['client_name'] ?? '');
$phone  = trim($data['client_phone'] ?? '');
$email  = trim($data['client_email'] ?? '');
$organization = trim($data['organization'] ?? '');
$comment      = trim($data['comment'] ?? '');
$options = $data['options'] ?? [];

// Повторная проверка на сервере
if ($itemId <= 0 || $qty <= 0 || $qty > 99 || $name === '' || $phone === '') {
    echo json_encode(['error' => 'Заполните все обязательные поля']);
    exit;
}

// Справочники должны совпадать с "Расчёт стоимости.php"
$catalog = [
    1 => ['name' => 'Щековая дробилка ЩД-10', 'price' => 1250000],
    2 => ['name' => 'Щековая дробилка ЩД-15', 'price' => 1780000],
    3 => ['name' => 'Конусная дробилка КСД-600', 'price' => 2450000],
    4 => ['name' => 'Конусная дробилка КСД-900', 'price' => 3150000],
    5 => ['name' => 'Ленточный конвейер ЛК-500', 'price' => 420000],
    6 => ['name' => 'Ленточный конвейер ЛК-800', 'price' => 560000],
    7 => ['name' => 'Пластинчатый питатель ПП-12', 'price' => 690000],
    8 => ['name' => 'Вибрационный питатель ВП-8', 'price' => 380000],
];

if (!isset($catalog[$itemId])) {
    echo json_encode(['error' => 'Позиция не найдена']);
    exit;
}

$price = $catalog[$itemId]['price'];
$optionsSum = array_sum(array_map('floatval', $options));
$discount = $qty >= 10 ? 0.10 : ($qty >= 5 ? 0.05 : 0);
$total = round($price * $qty * (1 - $discount) + $optionsSum);

// Сохраняем заявку
$conn = db_connect();
$stmt = $conn->prepare(
    "INSERT INTO orders (item_id, qty, total, client_name, organization, client_phone, client_email, comment, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())"
);
$stmt->bind_param('iddsssss', $itemId, $qty, $total, $name, $organization, $phone, $email, $comment);
$stmt->execute();
$orderId = $conn->insert_id;
$stmt->close();
$conn->close();

echo json_encode(['order_id' => $orderId, 'total' => $total]);
?>
