<?php
require_once 'db.php';
$conn = db_connect();
$result = $conn->query(
    "SELECT o.id, e.name, o.qty, o.total, o.client_name, o.client_phone, o.created_at
     FROM orders o
     LEFT JOIN equipment e ON e.id = o.item_id
     ORDER BY o.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Поступившие заявки</title>
</head>
<body>
    <h1>Поступившие заявки</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>№</th><th>Оборудование</th><th>Кол-во</th><th>Сумма, руб.</th>
            <th>Клиент</th><th>Телефон</th><th>Дата</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name'] ?? '—') ?></td>
            <td><?= $row['qty'] ?></td>
            <td><?= number_format($row['total'], 0, ',', ' ') ?></td>
            <td><?= htmlspecialchars($row['client_name']) ?></td>
            <td><?= htmlspecialchars($row['client_phone']) ?></td>
            <td><?= $row['created_at'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
