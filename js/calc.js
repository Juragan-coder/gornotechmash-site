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
    let qtyInput = document.getElementById('qty').trim();
    let price = select.selectedOptions[0]
        ? parseFloat(select.selectedOptions[0].dataset.price) : 0;
    let qty = parseInt(qtyInput, 10);
    let options = [];
    document.querySelectorAll('.option:checked').forEach(function(box) {
        options.push(parseFloat(box.value));
    });

    // Проверка ввода количества
    let info = document.getElementById('discount-info');
    if (qtyInput !== '' && (isNaN(qty) || qty <= 0 || qty > 99)) {
        info.textContent = 'Введите количество от 1 до 99';
        info.style.color = 'red';
        document.getElementById('total').textContent = '0';
        return;
    }
    info.textContent = '';

    if (!price || !qty) {
        document.getElementById('total').textContent = '0';
        return;
    }

    let total = calculateOrder(price, qty, options);
    document.getElementById('total').textContent = formatNumber(total);
    if (qty >= 10) {
        info.textContent = 'Скидка 10 %';
    } else if (qty >= 5) {
        info.textContent = 'Скидка 5 %';
    } else {
        info.textContent = '';
    }
}

document.addEventListener('input', recalc);
document.addEventListener('change', recalc);

// Отправка заявки на сервер
document.getElementById('send-order').addEventListener('click', function() {
    let qty = parseInt(document.getElementById('qty').value, 10);
    if (isNaN(qty) || qty <= 0) {
        document.getElementById('message').textContent =
            'Исправьте количество — заявка не будет отправлена.';
        return;
    }
    let options = [];
    document.querySelectorAll('.option:checked').forEach(function(box) {
        options.push(parseFloat(box.value));
    });
    let data = {
        item_id: document.getElementById('item').value,
        qty: qty,
        options: options,
        client_name: document.getElementById('client-name').value,
        client_phone: document.getElementById('client-phone').value,
        client_email: document.getElementById('client-email').value
    };
    fetch('order.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(data)
    })
    .then(function(resp) { return resp.json(); })
    .then(function(result) {
        document.getElementById('message').textContent =
            'Заявка №' + result.order_id + ' отправлена!';
    })
    .catch(function() {
        document.getElementById('message').textContent = 'Ошибка отправки заявки.';
    });
});
