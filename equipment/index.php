<?php
require_once 'db.php';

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
    'mount'    => ['name' => 'Монтаж',                 'price' => 85000],
    'delivery' => ['name' => 'Доставка',               'price' => 50000],
    'tuning'   => ['name' => 'Пусконаладочные работы', 'price' => 120000],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Расчёт стоимости заказа — ГТМ</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --brand-600: #2E5FB7;
    --brand-700: #244A8F;
    --brand-800: #1C396E;
    --brand-100: #E8EEF9;
    --brand-050: #F0F4FA;
    --n-0:   #FFFFFF;
    --n-50:  #F6F7F9;
    --n-100: #E3E7EC;
    --n-300: #9AA3AE;
    --n-600: #5A6472;
    --n-800: #1C242E;
    --radius: 10px;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    font-family: 'Inter', Arial, sans-serif;
    color: var(--n-800);
    background: var(--n-50);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  h1, h2, h3, .logo { font-family: 'Montserrat', Arial, sans-serif; }
  .container { max-width: 1200px; margin: 0 auto; padding: 0 60px; width: 100%; }
  main { flex: 1; }

  /* Шапка — как на главной */
  header {
    position: sticky; top: 0; z-index: 50;
    background: var(--n-0);
    border-bottom: 1px solid var(--n-100);
    width: 100%;
  }
  .header-inner { display: flex; align-items: center; gap: 32px; height: 72px; min-width: 0; }
  .logo {
    display: flex; align-items: center; gap: 10px;
    font-weight: 700; font-size: 18px; letter-spacing: 0.03em;
    color: var(--n-800); text-decoration: none; white-space: nowrap; flex-shrink: 0;
  }
  .logo-mark {
    width: 40px; height: 40px; border-radius: 8px;
    background: var(--brand-600); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700;
  }
  .main-nav { display: flex; align-items: center; gap: 28px; margin: 0 auto; min-width: 0; }
  .main-nav a {
    font-size: 14px; color: var(--n-600); text-decoration: none;
    white-space: nowrap; padding: 6px 0; border-bottom: 2px solid transparent;
  }
  .main-nav a:hover { color: var(--brand-600); }
  .main-nav a.active { color: var(--brand-600); font-weight: 600; border-bottom-color: var(--brand-600); }

  .btn {
    display: inline-block; padding: 10px 20px; border-radius: 8px;
    font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer;
    border: 1px solid transparent; white-space: nowrap; font-family: inherit;
    transition: background .15s, border-color .15s, color .15s;
  }
  .btn-primary { background: var(--brand-600); color: #fff; }
  .btn-primary:hover { background: var(--brand-700); }
  .btn-primary:active { background: var(--brand-800); }
  .btn-invert { background: #fff; color: var(--brand-600); border-color: #fff; }
  .btn-invert:hover { background: var(--brand-100); border-color: var(--brand-100); }

  /* Заголовок страницы */
  .page-head { margin: 32px 0 24px; }
  .page-head h1 { font-size: 28px; font-weight: 600; }
  .page-head p { margin-top: 8px; font-size: 14px; color: var(--n-600); }

  /* Карточка калькулятора — в стиле feature-card */
  .calc-card {
    background: var(--n-0);
    border: 1px solid var(--n-100);
    border-top: 3px solid var(--brand-600);
    border-radius: var(--radius);
    padding: 32px;
    margin-bottom: 48px;
  }

  .calc-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
  }
  .field { display: flex; flex-direction: column; gap: 8px; }
  .field label { font-size: 14px; font-weight: 600; }
  .field input, .field select {
    height: 44px; padding: 0 14px;
    border: 1px solid var(--n-100); border-radius: 8px;
    font-size: 14px; font-family: inherit; color: var(--n-800);
    background: var(--n-50); outline: none;
    transition: border-color .15s, background .15s;
  }
  .field input:focus, .field select:focus { border-color: var(--brand-600); background: #fff; }

  /* Опции */
  .options {
    margin-top: 24px;
    border: 1px solid var(--brand-100);
    background: var(--brand-050);
    border-radius: 8px;
    padding: 20px;
  }
  .options legend, .options .legend {
    font-size: 14px; font-weight: 600; margin-bottom: 12px;
  }
  .opt {
    display: flex; align-items: center; gap: 10px;
    font-size: 14px; padding: 6px 0; cursor: pointer; color: var(--n-600);
  }
  .opt input { width: 18px; height: 18px; accent-color: var(--brand-600); }

  /* Итог — акцентный блок */
  .result {
    margin-top: 24px;
    background: linear-gradient(90deg, var(--brand-600), var(--brand-700));
    color: #fff; border-radius: 8px;
    padding: 20px 24px;
    display: flex; align-items: center; justify-content: space-between;
    gap: 16px; flex-wrap: wrap;
  }
  .result-label { font-size: 15px; font-weight: 500; }
  #total { font-family: 'Montserrat', sans-serif; font-size: 28px; font-weight: 700; white-space: nowrap; }
  #discount-info { display: block; font-size: 13px; color: rgba(255,255,255,.85); }

  /* Контакты */
  .contacts {
    margin-top: 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
  }

  .send-row { margin-top: 24px; display: flex; align-items: center; gap: 16px; }
  #send-order {
    padding: 12px 28px; font-size: 15px;
  }
  #message { font-size: 14px; font-weight: 600; color: var(--brand-600); }
  #message.error { color: #C0392B; }

  /* Подвал — как на главной */
  footer { background: var(--n-800); color: #fff; width: 100%; margin-top: auto; }
  .footer-inner {
    display: grid; grid-template-columns: 1.4fr 1fr 1fr;
    gap: 32px; align-items: start; padding: 28px 60px;
  }
  .footer-contacts { font-size: 14px; line-height: 1.7; color: rgba(255,255,255,.85); }
  .footer-contacts a { color: #fff; text-decoration: none; }
  .footer-nav { display: flex; flex-direction: column; gap: 6px; font-size: 14px; }
  .footer-nav a { color: rgba(255,255,255,.85); text-decoration: none; }
  .footer-nav a:hover { color: #fff; text-decoration: underline; }
  .footer-nav.right { justify-self: end; text-align: right; }

  @media (max-width: 900px) {
    .container { padding: 0 24px; }
    .main-nav { display: none; }
    .calc-grid, .contacts { grid-template-columns: 1fr; }
    .footer-inner { grid-template-columns: 1fr; padding: 24px; }
    .footer-nav.right { justify-self: start; text-align: left; }
  }
</style>
</head>
<body>

  <!-- Шапка -->
  <header>
    <div class="container header-inner">
      <a href="Главная страница.html" class="logo">
        <span class="logo-mark">ГТМ</span>
        <span class="logo-name">ГОРНТЕХМАШ</span>
      </a>
      <nav class="main-nav">
        <a href="Каталог.html">Каталог</a>
        <a href="О компании.html">О компании</a>
        <a href="Расчёт стоимости.php" class="active">Расчёт стоимости</a>
        <a href="Страница входа.html">Личный кабинет</a>
        <a href="Контакты.html">Контакты</a>
      </nav>
      <div class="header-right">
        <a href="Оставить заявку.html" class="btn btn-primary">Оставить заявку</a>
      </div>
    </div>
  </header>

  <main>
    <div class="container">
      <div class="page-head">
        <h1>Расчёт стоимости заказа</h1>
        <p>Выберите оборудование, укажите количество и дополнительные опции — итоговая стоимость пересчитается автоматически. При заказе от 5 единиц действует скидка 5 %, от 10 единиц — 10 %.</p>
      </div>

      <div class="calc-card">
        <div class="calc-grid">
          <div class="field">
            <label for="item">Позиция оборудования</label>
            <select id="item">
              <option value="">— выберите —</option>
              <?php foreach ($catalog as $id => $item): ?>
                <option value="<?= $id ?>" data-price="<?= $item['price'] ?>">
                  <?= htmlspecialchars($item['name']) ?> — <?= number_format($item['price'], 0, ',', ' ') ?> руб.
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="qty">Количество единиц</label>
            <input type="text" id="qty" placeholder="от 1 до 99">
          </div>
        </div>

        <fieldset class="options" style="border:none;">
          <div class="legend">Дополнительные опции</div>
          <?php foreach ($optionsList as $opt): ?>
            <label class="opt">
              <input type="checkbox" class="option" value="<?= $opt['price'] ?>">
              <?= $opt['name'] ?> (+<?= number_format($opt['price'], 0, ',', ' ') ?> руб.)
            </label>
          <?php endforeach; ?>
        </fieldset>

        <div class="result">
          <span class="result-label">Итоговая стоимость</span>
          <span><span id="total">0</span> руб.
            <span id="discount-info"></span>
          </span>
        </div>

        <div class="contacts">
          <div class="field">
            <label for="client-name">Ваше имя</label>
            <input type="text" id="client-name">
          </div>
          <div class="field">
            <label for="client-phone">Телефон</label>
            <input type="text" id="client-phone">
          </div>
          <div class="field">
            <label for="client-email">Электронная почта</label>
            <input type="text" id="client-email">
          </div>
        </div>

        <div class="send-row">
          <button id="send-order" class="btn btn-primary">Отправить заявку</button>
          <span id="message"></span>
        </div>
      </div>
    </div>
  </main>

  <!-- Подвал -->
  <footer>
    <div class="footer-inner">
      <div class="footer-contacts">
        Телефон: <a href="tel:+70000000000">+7 (000) 000-00-00</a><br>
        E-mail: <a href="mailto:info@example.ru">info@example.ru</a>
      </div>
      <nav class="footer-nav">
        <a href="Каталог.html">Каталог</a>
        <a href="О компании.html">О компании</a>
        <a href="Страница входа.html">Личный кабинет</a>
        <a href="Контакты.html">Контакты</a>
      </nav>
      <nav class="footer-nav right">
        <a href="Сертификат ТР ТС.pdf">Сертификаты</a>
        <a href="#">Политика конфиденциальности</a>
      </nav>
    </div>
  </footer>

  <script src="calc.js"></script>
</body>
</html>
