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
    ['name' => 'Монтаж',                 'price' => 85000],
    ['name' => 'Доставка',               'price' => 50000],
    ['name' => 'Пусконаладочные работы', 'price' => 120000],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Оставить заявку — ГОРНТЕХМАШ</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  /* ...ВАШИ СТИЛИ ПОЛНОСТЬЮ БЕЗ ИЗМЕНЕНИЙ... */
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
  html { scrollbar-gutter: stable; }
  body {
    font-family: 'Inter', Arial, sans-serif;
    color: var(--n-800);
    background: var(--n-50);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  h1, h2, h3, h4, .logo { font-family: 'Montserrat', Arial, sans-serif; }
  .container { max-width: 1200px; margin: 0 auto; padding: 0 60px; width: 100%; }
  main { flex: 1; }

  header { position: sticky; top: 0; z-index: 50; background: var(--n-0); border-bottom: 1px solid var(--n-100); width: 100%; }
  .header-inner { display: flex; align-items: center; gap: 32px; height: 72px; min-width: 0; }
  .logo { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; letter-spacing: 0.03em; color: var(--n-800); text-decoration: none; white-space: nowrap; flex-shrink: 0; }
  .logo-mark { width: 40px; height: 40px; border-radius: 8px; background: var(--brand-600); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; }
  .main-nav { display: flex; align-items: center; gap: 28px; margin: 0 auto; min-width: 0; }
  .main-nav a { font-size: 14px; color: var(--n-600); text-decoration: none; white-space: nowrap; padding: 6px 0; border-bottom: 2px solid transparent; text-align: center; }
  .main-nav a::after { content: attr(data-text); display: block; height: 0; overflow: hidden; visibility: hidden; font-weight: 600; }
  .main-nav a:hover { color: var(--brand-600); }
  .main-nav a.active { color: var(--brand-600); font-weight: 600; border-bottom-color: var(--brand-600); }
  .header-right { display: flex; align-items: center; gap: 16px; margin-left: auto; flex-shrink: 1; min-width: 0; }
  .search { flex: 0 1 200px; min-width: 130px; height: 40px; border: 1px solid var(--n-100); border-radius: 8px; padding: 0 14px; font-size: 14px; font-family: inherit; color: var(--n-800); background: var(--n-50); outline: none; }
  .search::placeholder { color: var(--n-300); }
  .search:focus { border-color: var(--brand-600); background: #fff; }

  .btn { display: inline-block; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; border: 1px solid transparent; transition: background .15s, border-color .15s, color .15s; white-space: nowrap; font-family: inherit; }
  .btn-primary { background: var(--brand-600); color: #fff; }
  .btn-primary:hover { background: var(--brand-700); }
  .btn-primary:active { background: var(--brand-800); }

  .burger { display: none; flex-direction: column; justify-content: center; align-items: center; gap: 5px; width: 42px; height: 42px; flex-shrink: 0; background: var(--brand-050); border: 1px solid var(--brand-100); border-radius: 8px; cursor: pointer; transition: background .15s, border-color .15s; }
  .burger:hover { background: var(--brand-100); border-color: var(--brand-600); }
  .burger span { display: block; width: 20px; height: 2px; background: var(--n-800); border-radius: 2px; transition: transform .2s, opacity .2s; }
  .burger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
  .burger.open span:nth-child(2) { opacity: 0; }
  .burger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }
  .mobile-nav { display: none; flex-direction: column; background: var(--n-0); border-bottom: 1px solid var(--n-100); padding: 8px 16px 16px; }
  .mobile-nav a { padding: 12px 4px; font-size: 15px; color: var(--n-800); text-decoration: none; border-bottom: 1px solid var(--n-100); }
  .mobile-nav a.active { color: var(--brand-600); font-weight: 600; }
  .mobile-nav.open { display: flex; }

  .breadcrumbs { margin: 24px 0 16px; font-size: 13px; color: var(--n-300); }
  .breadcrumbs a { color: var(--n-300); text-decoration: none; }
  .breadcrumbs a:hover { color: var(--brand-600); }
  .breadcrumbs .sep { margin: 0 8px; }
  .page-title { font-size: 32px; font-weight: 600; margin-bottom: 32px; }

  .form-wrapper { max-width: 760px; margin: 0 auto 64px; background: var(--n-0); border: 1px solid var(--n-100); border-radius: var(--radius); padding: 28px; }
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px; }
  .form-field { display: flex; flex-direction: column; gap: 6px; }
  .form-field.full { grid-column: 1 / -1; }
  .form-field label { font-size: 13px; font-weight: 500; color: var(--n-600); }
  .form-field input, .form-field textarea, .form-field select {
    height: 44px; border: 1px solid var(--n-100); border-radius: 8px; padding: 0 14px;
    font-size: 14px; font-family: inherit; color: var(--n-800); background: var(--n-50);
    outline: none; width: 100%; transition: border-color .15s, background .15s;
  }
  .form-field textarea { height: auto; min-height: 110px; padding: 12px 14px; resize: vertical; }
  .form-field input::placeholder, .form-field textarea::placeholder { color: var(--n-300); }
  .form-field input:focus, .form-field textarea:focus, .form-field select:focus { border-color: var(--brand-600); background: #fff; }
  .form-note { font-size: 12px; color: var(--n-300); line-height: 1.5; margin-bottom: 20px; }

  /* ============ Блок расчёта ============ */
  .calc-section { margin-bottom: 24px; }
  .calc-section-title { font-size: 14px; font-weight: 600; color: var(--n-800); margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
  .calc-step {
    width: 22px; height: 22px; border-radius: 50%; flex-shrink: 0;
    background: var(--brand-600); color: #fff; font-size: 12px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Montserrat', Arial, sans-serif;
  }
  .calc-options {
    border: 1px solid var(--brand-100); background: var(--brand-050);
    border-radius: 8px; padding: 16px; margin-bottom: 20px;
  }
  .calc-options .legend { font-size: 13px; font-weight: 500; color: var(--n-600); margin-bottom: 10px; }
  .opt { display: flex; align-items: center; gap: 10px; font-size: 14px; padding: 5px 0; cursor: pointer; color: var(--n-600); }
  .opt input { width: 18px; height: 18px; accent-color: var(--brand-600); }
  .calc-result {
    background: linear-gradient(90deg, var(--brand-600), var(--brand-700));
    color: #fff; border-radius: 8px; padding: 18px 22px;
    display: flex; align-items: center; justify-content: space-between;
    gap: 16px; flex-wrap: wrap; margin-bottom: 28px;
  }
  .calc-result-label { font-size: 14px; font-weight: 500; }
  .calc-total { font-family: 'Montserrat', sans-serif; font-size: 26px; font-weight: 700; white-space: nowrap; }
  #discount-info { display: block; font-size: 12px; color: rgba(255,255,255,.85); }

  .reveal { opacity: 0; transform: translateY(40px); transition: opacity .7s ease, transform .7s ease; }
  .reveal.visible { opacity: 1; transform: translateY(0); }
  @media (prefers-reduced-motion: reduce) { .reveal { opacity: 1; transform: none; transition: none; } }

  footer { background: var(--n-800); color: #fff; width: 100%; margin-top: auto; }
  .footer-inner { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1.2fr; gap: 32px; align-items: start; padding: 28px 60px; }
  .footer-req { border: 1px solid rgba(255,255,255,.25); border-radius: 8px; padding: 10px 16px; font-size: 13px; color: rgba(255,255,255,.75); justify-self: start; }
  .footer-contacts { font-size: 14px; line-height: 1.7; color: rgba(255,255,255,.85); }
  .footer-contacts a { color: #fff; text-decoration: none; }
  .footer-nav { display: flex; flex-direction: column; gap: 6px; font-size: 14px; }
  .footer-nav a { color: rgba(255,255,255,.85); text-decoration: none; white-space: nowrap; }
  .footer-nav a:hover { color: #fff; text-decoration: underline; }
  .footer-nav.right { justify-self: end; text-align: right; }

  @media (max-width: 1100px) {
    .container { padding: 0 32px; }
    .footer-inner { padding: 28px 32px; grid-template-columns: 1fr 1fr; }
    .search { flex-basis: 150px; }
    .main-nav { gap: 18px; }
    .footer-nav.right { justify-self: start; text-align: left; }
  }
  @media (max-width: 900px) {
    .main-nav { display: none; }
    .burger { display: flex; }
    .form-grid { grid-template-columns: 1fr; }
    .footer-inner { grid-template-columns: 1fr; }
  }
  @media (max-width: 640px) {
    .container { padding: 0 16px; }
    .search { display: none; }
    .header-right { gap: 10px; }
    .header-right .btn { padding: 9px 12px; font-size: 12px; }
    .header-inner { gap: 12px; height: 64px; }
    .logo { font-size: 16px; }
    .logo-name { display: none; }
    .logo-mark { width: 34px; height: 34px; font-size: 11px; }
    .breadcrumbs { margin-top: 20px; }
    .page-title { font-size: 24px; margin-bottom: 20px; }
    .form-wrapper { margin-bottom: 40px; padding: 20px 16px; }
    .form-grid { gap: 14px; }
    .form-wrapper .btn-primary { width: 100%; padding: 13px 20px; font-size: 14px; }
    .footer-inner { padding: 24px 16px; grid-template-columns: 1fr; gap: 20px; }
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
        <a href="Каталог.html" data-text="Каталог">Каталог</a>
        <a href="О компании.html" data-text="О компании">О компании</a>
        <a href="Страница входа.html" data-text="Личный кабинет">Личный кабинет</a>
        <a href="Контакты.html" data-text="Контакты">Контакты</a>
      </nav>
      <div class="header-right">
        <a href="Оставить заявку.php" class="btn btn-primary">Оставить заявку</a>
        <input type="search" class="search" placeholder="Поиск по каталогу...">
      </div>
      <button class="burger" id="burgerBtn" aria-label="Меню">
        <span></span><span></span><span></span>
      </button>
    </div>
    <nav class="mobile-nav" id="mobileNav">
      <a href="Каталог.html">Каталог</a>
      <a href="О компании.html">О компании</a>
      <a href="Страница входа.html">Личный кабинет</a>
      <a href="Контакты.html">Контакты</a>
    </nav>
  </header>

  <main>
    <div class="container">
      <nav class="breadcrumbs">
        <a href="Главная страница.html">Главная</a>
        <span class="sep">/</span>
        <span>Оставить заявку</span>
      </nav>

      <h1 class="page-title">Оставить заявку</h1>

      <div class="form-wrapper reveal">
        <form id="order-form" class="js-gtm-form" data-entity="Заявка" novalidate>

          <!-- Шаг 1: расчёт стоимости -->
          <div class="calc-section">
            <div class="calc-section-title"><span class="calc-step">1</span> Расчёт стоимости заказа</div>
            <div class="form-grid">
              <div class="form-field">
                <label for="item">Оборудование</label>
                <select id="item">
                  <option value="">— выберите —</option>
                  <?php foreach ($catalog as $id => $item): ?>
                    <option value="<?= $id ?>" data-price="<?= $item['price'] ?>">
                      <?= htmlspecialchars($item['name']) ?> — <?= number_format($item['price'], 0, ',', ' ') ?> руб.
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-field">
                <label for="qty">Количество единиц</label>
                <input type="text" id="qty" placeholder="от 1 до 99">
              </div>
            </div>

            <div class="calc-options">
              <div class="legend">Дополнительные опции</div>
              <?php foreach ($optionsList as $opt): ?>
                <label class="opt">
                  <input type="checkbox" class="option" value="<?= $opt['price'] ?>">
                  <?= $opt['name'] ?> (+<?= number_format($opt['price'], 0, ',', ' ') ?> руб.)
                </label>
              <?php endforeach; ?>
            </div>

            <div class="calc-result">
              <span class="calc-result-label">Итоговая стоимость</span>
              <span><span class="calc-total"><span id="total">0</span> руб.</span>
                <span id="discount-info"></span>
              </span>
            </div>
          </div>

          <!-- Шаг 2: контакты -->
          <div class="calc-section">
            <div class="calc-section-title"><span class="calc-step">2</span> Контактные данные</div>
            <div class="form-grid">
              <div class="form-field">
                <label for="client-name">Контактное лицо</label>
                <input type="text" id="client-name" name="name" placeholder="ФИО">
              </div>
              <div class="form-field">
                <label for="r-org">Организация</label>
                <input type="text" id="r-org" name="organization" placeholder="Название организации">
              </div>
              <div class="form-field">
                <label for="client-phone">Телефон</label>
                <input type="tel" id="client-phone" name="phone" placeholder="+7 (___) ___-__-__">
              </div>
              <div class="form-field">
                <label for="client-email">E-mail</label>
                <input type="email" id="client-email" name="email" placeholder="you@company.ru">
              </div>
              <div class="form-field full">
                <label for="r-comment">Комментарий / ТЗ</label>
                <textarea id="r-comment" name="comment" placeholder="Опишите задачу: тип оборудования, характеристики, производительность, сроки..."></textarea>
              </div>
            </div>
          </div>

          <p class="form-note">Нажимая «Отправить заявку», вы соглашаетесь с политикой конфиденциальности и обработкой персональных данных.</p>

          <button type="submit" id="send-order" class="btn btn-primary">Отправить заявку</button>
        </form>
      </div>
    </div>
  </main>

  <!-- Подвал -->
  <footer>
    <div class="footer-inner">
      <div class="footer-req">Реквизиты ИНН / ОГРН, адрес</div>
      <div class="footer-contacts">
        Телефон: <a href="tel:+70000000000">+7 (000) 000-00-00</a><br>
        E-mail: <a href="mailto:info@example.ru">info@example.ru</a>
      </div>
      <nav class="footer-nav">
        <a href="Главная страница.html">Главная</a>
        <a href="Каталог.html">Каталог</a>
        <a href="О компании.html">О компании</a>
        <a href="Контакты.html">Контакты</a>
      </nav>
      <nav class="footer-nav right">
        <a href="Сертификат ТР ТС.pdf" download>Сертификаты</a>
        <a href="#">Политика конфиденциальности</a>
      </nav>
    </div>
  </footer>

  <!-- Бургер, появление блоков и модалки — ваш код без изменений -->
  <script>
    const burgerBtn = document.getElementById('burgerBtn');
    const mobileNav = document.getElementById('mobileNav');
    burgerBtn.addEventListener('click', () => {
      mobileNav.classList.toggle('open');
      burgerBtn.classList.toggle('open');
    });

    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });
    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
  </script>

  <script>
    // ============ Модалки (ваши, без изменений) ============
    (function () {
      'use strict';

      var style = document.createElement('style');
      style.textContent = `
        .gtm-modal-overlay { position: fixed; inset: 0; background: rgba(28, 36, 46, .45); display: flex; align-items: center; justify-content: center; z-index: 1000; opacity: 0; transition: opacity .2s; }
        .gtm-modal-overlay.show { opacity: 1; }
        .gtm-modal { max-width: 420px; width: calc(100% - 32px); border-radius: 12px; padding: 28px; display: flex; align-items: flex-start; gap: 16px; box-shadow: 0 16px 48px rgba(28, 36, 46, .2); transform: translateY(8px); transition: transform .2s; background: #fff; }
        .gtm-modal-overlay.show .gtm-modal { transform: translateY(0); }
        .gtm-modal.success { background: #E8F5E9; border: 2px solid #2E7D32; color: #1B5E20; }
        .gtm-modal.error { background: #FDECEA; border: 2px solid #C62828; color: #8E1B14; }
        .gtm-modal-icon { width: 44px; height: 44px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; color: #fff; }
        .gtm-modal.success .gtm-modal-icon { background: #2E7D32; }
        .gtm-modal.error .gtm-modal-icon { background: #C62828; }
        .gtm-modal-title { font-family: 'Montserrat', Arial, sans-serif; font-size: 17px; font-weight: 600; margin-bottom: 6px; }
        .gtm-modal-text { font-size: 14px; line-height: 1.5; }
        .gtm-modal-text ul { margin: 8px 0 0; padding-left: 18px; }
        .gtm-modal-text li { margin-bottom: 2px; }
        .gtm-modal-close { margin-left: auto; background: transparent; border: none; cursor: pointer; font-size: 20px; line-height: 1; color: inherit; opacity: .6; padding: 2px; }
        .gtm-modal-close:hover { opacity: 1; }
      `;
      document.head.appendChild(style);

      var overlayEl = null;

      window.gtmShowModal = function (type, title, html) {
        closeModal(true);
        overlayEl = document.createElement('div');
        overlayEl.className = 'gtm-modal-overlay';
        var icon = type === 'success'
          ? '<svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 12.5L9.5 18L20 6.5" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>'
          : '<svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5V14" stroke="#fff" stroke-width="3" stroke-linecap="round"/><circle cx="12" cy="18.5" r="1.8" fill="#fff"/></svg>';
        overlayEl.innerHTML =
          '<div class="gtm-modal ' + type + '" role="alert" aria-live="assertive">' +
            '<div class="gtm-modal-icon">' + icon + '</div>' +
            '<div>' +
              '<div class="gtm-modal-title">' + title + '</div>' +
              '<div class="gtm-modal-text">' + html + '</div>' +
            '</div>' +
            '<button class="gtm-modal-close" aria-label="Закрыть">&times;</button>' +
          '</div>';
        document.body.appendChild(overlayEl);
        requestAnimationFrame(function () { overlayEl.classList.add('show'); });
        overlayEl.querySelector('.gtm-modal-close').addEventListener('click', function () { closeModal(); });
        overlayEl.addEventListener('click', function (e) { if (e.target === overlayEl) closeModal(); });
        document.addEventListener('keydown', escHandler);
      };

      function escHandler(e) { if (e.key === 'Escape') closeModal(); }

      function closeModal(instant) {
        document.removeEventListener('keydown', escHandler);
        if (!overlayEl) return;
        var el = overlayEl;
        overlayEl = null;
        if (instant) { el.remove(); return; }
        el.classList.remove('show');
        setTimeout(function () { el.remove(); }, 200);
      }
    })();
  </script>

  <!-- Отправка заявки в базу -->
  <script>
    document.getElementById('order-form').addEventListener('submit', function (e) {
      e.preventDefault();

      var form = this;
      var invalid = [];
      form.querySelectorAll('input, select, textarea').forEach(function (field) {
        field.style.borderColor = '';
        if (field.required !== true && field.value.trim() !== '' || field.value.trim() === '') {
          // валидация ниже
        }
      });

      var name  = document.getElementById('client-name').value.trim();
      var phone = document.getElementById('client-phone').value.trim();
      var email = document.getElementById('client-email').value.trim();
      var itemId = document.getElementById('item').value;
      var qty = parseInt(document.getElementById('qty').value, 10);

      if (name === '')  { mark('client-name');  invalid.push('Контактное лицо — заполните корректно'); }
      if (phone === '') { mark('client-phone'); invalid.push('Телефон — заполните корректно'); }
      if (email === '' || email.indexOf('@') === -1) { mark('client-email'); invalid.push('E-mail — заполните корректно'); }
      if (itemId === '') { mark('item'); invalid.push('Оборудование — выберите позицию'); }
      if (isNaN(qty) || qty <= 0 || qty > 99) { mark('qty'); invalid.push('Количество — укажите от 1 до 99'); }

      function mark(id) { document.getElementById(id).style.borderColor = '#C62828'; }

      if (invalid.length) {
        gtmShowModal('error', 'Не удалось отправить',
          'Проверьте данные:' +
          '<ul>' + invalid.map(function (t) { return '<li>' + t + '</li>'; }).join('') + '</ul>');
        return;
      }

      var options = [];
      document.querySelectorAll('.option:checked').forEach(function (box) {
        options.push(parseFloat(box.value));
      });

      fetch('order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          item_id: itemId,
          qty: qty,
          options: options,
          client_name: name,
          client_phone: phone,
          client_email: email,
          organization: document.getElementById('r-org').value.trim(),
          comment: document.getElementById('r-comment').value.trim()
        })
      })
      .then(function (resp) { return resp.json(); })
      .then(function (result) {
        if (result.error) {
          gtmShowModal('error', 'Не удалось отправить', result.error);
          return;
        }
        gtmShowModal('success', 'Заявка №' + result.order_id + ' успешно отправлена!',
          'Менеджер свяжется с вами в рабочее время в течение часа.<br>Сумма заказа: <b>' +
          String(result.total).replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' руб.</b>');
        form.reset();
        document.getElementById('total').textContent = '0';
        document.getElementById('discount-info').textContent = '';
      })
      .catch(function () {
        gtmShowModal('error', 'Ошибка отправки', 'Не удалось связаться с сервером. Попробуйте ещё раз.');
      });
    });
  </script>

  <script src="calc.js"></script>
</body>
</html>
