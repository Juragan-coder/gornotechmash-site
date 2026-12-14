/* =========================================================
   form-modals.js — модальные окна для форм ГТМ
   Зелёное окно: успех. Красное: ошибки валидации.
   ========================================================= */

   (function () {
    'use strict';
  
    // ---------- Стили модалки (вставляются один раз) ----------
    const style = document.createElement('style');
    style.textContent = `
      .gtm-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(28, 36, 46, .45);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        opacity: 0;
        transition: opacity .2s;
      }
      .gtm-modal-overlay.show { opacity: 1; }
  
      .gtm-modal {
        max-width: 420px;
        width: calc(100% - 32px);
        border-radius: 12px;
        padding: 28px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        box-shadow: 0 16px 48px rgba(28, 36, 46, .2);
        transform: translateY(8px);
        transition: transform .2s;
      }
      .gtm-modal-overlay.show .gtm-modal { transform: translateY(0); }
  
      /* Успех: светло-зелёный фон, зелёная обводка */
      .gtm-modal.success {
        background: #E8F5E9;
        border: 2px solid #2E7D32;
        color: #1B5E20;
      }
  
      /* Ошибка: красная рамка, светлый фон */
      .gtm-modal.error {
        background: #FDECEA;
        border: 2px solid #C62828;
        color: #8E1B14;
      }
  
      .gtm-modal-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
      }
      .gtm-modal.success .gtm-modal-icon { background: #2E7D32; }
      .gtm-modal.error   .gtm-modal-icon { background: #C62828; }
  
      .gtm-modal-title {
        font-family: 'Montserrat', Arial, sans-serif;
        font-size: 17px;
        font-weight: 600;
        margin-bottom: 6px;
      }
      .gtm-modal-text {
        font-size: 14px;
        line-height: 1.5;
      }
      .gtm-modal-text ul {
        margin: 8px 0 0;
        padding-left: 18px;
      }
      .gtm-modal-text li { margin-bottom: 2px; }
  
      .gtm-modal-close {
        margin-left: auto;
        background: transparent;
        border: none;
        cursor: pointer;
        font-size: 20px;
        line-height: 1;
        color: inherit;
        opacity: .6;
        padding: 2px;
      }
      .gtm-modal-close:hover { opacity: 1; }
    `;
    document.head.appendChild(style);
  
    // ---------- Показ модалки ----------
    let overlayEl = null;
  
    function showModal(type, title, html) {
      closeModal(true);
  
      overlayEl = document.createElement('div');
      overlayEl.className = 'gtm-modal-overlay';
  
      const icon = type === 'success'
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
      requestAnimationFrame(() => overlayEl.classList.add('show'));
  
      overlayEl.querySelector('.gtm-modal-close').addEventListener('click', closeModal);
      overlayEl.addEventListener('click', (e) => { if (e.target === overlayEl) closeModal(); });
      document.addEventListener('keydown', escHandler);
    }
  
    function escHandler(e) { if (e.key === 'Escape') closeModal(); }
  
    function closeModal(instant) {
      document.removeEventListener('keydown', escHandler);
      if (!overlayEl) return;
      const el = overlayEl;
      overlayEl = null;
      if (instant) { el.remove(); return; }
      el.classList.remove('show');
      setTimeout(() => el.remove(), 200);
    }
  
    // ---------- Счётчик заявок: первый успех = №11 ----------
    function nextRequestNumber() {
      let n = parseInt(localStorage.getItem('gtm_request_counter') || '10', 10) + 1;
      localStorage.setItem('gtm_request_counter', String(n));
      return n;
    }
  
    // ---------- Подключение форм ----------
    function bindForm(form) {
      // Отключаем родные всплывашки браузера — ошибки показываем своей модалкой
      form.setAttribute('novalidate', 'novalidate');
  
      form.addEventListener('submit', function (e) {
        e.preventDefault();
  
        const invalid = [];
        form.querySelectorAll('input, textarea').forEach((field) => {
          field.style.borderColor = '';
          if (!field.checkValidity()) {
            field.style.borderColor = '#C62828';
            const label = form.querySelector('label[for="' + field.id + '"]');
            invalid.push((label ? label.textContent : field.name) + ' — заполните корректно');
          }
        });
  
        if (invalid.length) {
          showModal('error', 'Не удалось отправить',
            'Проверьте данные:' +
            '<ul>' + invalid.map(t => '<li>' + t + '</li>').join('') + '</ul>');
          return;
        }
  
        // TODO: здесь позже будет отправка на сервер (fetch на бэкенд)
        const num = nextRequestNumber();
        const kind = form.dataset.entity || 'Заявка'; // «Заявка» или «Обращение»
  
        showModal('success',
          kind + ' №' + num + ' успешно отправлена!',
          'Менеджер свяжется с вами в рабочее время в течение часа.');
  
        form.reset();
      });
    }
  
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('form.js-gtm-form').forEach(bindForm);
    });
  })();