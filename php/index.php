<?php
require_once 'db.php';

// Каталог оборудования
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

$optionsList = [
    'mount'    => ['name' => 'Монтаж',              'price' => 85000],
    'delivery' => ['name' => 'Доставка',            'price' => 50000],
    'tuning'   => ['name' => 'Пусконаладочные работы', 'price' => 120000],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Расчёт стоимости заказа оборудования</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Расчёт стоимости заказа горно-шахтного и дробильного оборудования</h1>

    <div class="calc-block">
        <label for="item">Позиция оборудования:</label>
        <select id="item">
            <option value="">— выберите —</option>
            <?php foreach ($catalog as $id => $item): ?>
                <option value="<?= $id ?>" data-price="<?= $item['price'] ?>">
                    <?= htmlspecialchars($item['name']) ?> — <?= number_format($item['price'], 0, ',', ' ') ?> руб.
                </option>
            <?php endforeach; ?>
        </select>

        <label for="qty">Количество единиц:</label>
        <input type="text" id="qty" placeholder="от 1 до 99">

        <fieldset>
            <legend>Дополнительные опции:</legend>
            <?php foreach ($optionsList as $key => $opt): ?>
                <label class="opt">
                    <input type="checkbox" class="option" value="<?= $opt['price'] ?>">
                    <?= $opt['name'] ?> (+<?= number_format($opt['price'], 0, ',', ' ') ?> руб.)
                </label>
            <?php endforeach; ?>
        </fieldset>

        <div class="result">
            Итоговая стоимость: <span id="total">0</span> руб.
            <span id="discount-info"></span>
        </div>

        <label for="client-name">Ваше имя:</label>
        <input type="text" id="client-name">
        <label for="client-phone">Телефон:</label>
        <input type="text" id="client-phone">
        <label for="client-email">Электронная почта:</label>
        <input type="text" id="client-email">

        <button id="send-order">Отправить заявку</button>
        <div id="message"></div>
    </div>

    <script src="calc.js"></script>
</body>
</html>
