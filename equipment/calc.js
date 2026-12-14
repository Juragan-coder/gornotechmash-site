// Скидки: от 5 единиц — 5 %, от 10 единиц — 10 %
function calculateOrder(price, qty, options) {
    let sum = price * qty;
    let discount = qty >= 10 ? 0.10 : (qty >= 5 ? 0.05 : 0);
    sum = sum * (1 - discount);
    options.forEach(function(opt) {
        sum += opt;
    });
    return Math.round(sum);
}

function formatNumber(n) {
    return String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
}

function recalc() {
    let select = document.getElementById('item');
    let qtyInput = document.getElementById('qty').value.trim();
    let price = select.selectedOptions[0]
        ? parseFloat(select.selectedOptions[0].dataset.price) : 0;
    let qty = parseInt(qtyInput, 10);
    let options = [];
    document.querySelectorAll('.option:checked').forEach(function(box) {
        options.push(parseFloat(box.value));
    });

    let info = document.getElementById('discount-info');
    if (qtyInput !== '' && (isNaN(qty) || qty <= 0 || qty > 99)) {
        info.textContent = 'Введите количество от 1 до 99';
        info.style.color = '#C62828';
        document.getElementById('total').textContent = '0';
        return;
    }
    info.textContent = '';
    info.style.color = '';

    if (!price || !qty) {
        document.getElementById('total').textContent = '0';
        return;
    }

    let total = calculateOrder(price, qty, options);
    document.getElementById('total').textContent = formatNumber(total);
    if (qty >= 10) {
        info.textContent = 'Скидка 10 % уже учтена';
    } else if (qty >= 5) {
        info.textContent = 'Скидка 5 % уже учтена';
    }
}

document.addEventListener('input', recalc);
document.addEventListener('change', recalc);

// Предвыбор позиции из ссылки вида "Оставить заявку.php?item=3"
(function() {
    let params = new URLSearchParams(window.location.search);
    let itemId = params.get('item');
    if (itemId) {
        let select = document.getElementById('item');
        select.value = itemId;
        recalc();
    }
})();
