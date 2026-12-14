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
$options = $data['options'] ?? [];

// Повторная проверка на сервере
if ($itemId <= 0 || $qty <= 0 || $qty > 99 || $name === '' || $phone === '') {
    echo json_encode(['error' => 'Заполните все обязательные поля']);
    exit;
}

// Справочники должны совпадать с index.php
$catalog = [ /* те же 8 позиций, что и в index.php */ ];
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
    "INSERT INTO orders (item_id, qty, total, client_name, client_phone, client_email, created_at)
     VALUES (?, ?, ?, ?, ?, ?, NOW())"
);
$stmt->bind_param('iidsss', $itemId, $qty, $total, $name, $phone, $email);
$stmt->execute();
$orderId = $conn->insert_id;
$stmt->close();
$conn->close();

echo json_encode(['order_id' => $orderId, 'total' => $total]);
?>
