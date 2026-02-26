let cart = [];

function addToCart(id, name, price) {
    let item = cart.find(p => p.id === id);

    if (item) {
        item.qty++;
    } else {
        cart.push({ id, name, price, qty: 1 });
    }

    renderCart();
}

function removeItem(index) {
    cart.splice(index, 1);
    renderCart();
}

function renderCart() {
    let html = '';
    let total = 0;

    cart.forEach((item, index) => {
        let subtotal = item.price * item.qty;
        total += subtotal;

        html += `
        <tr>
            <td>${item.name}</td>
            <td>
                <button onclick="cart[${index}].qty--; if(cart[${index}].qty<=0) removeItem(${index}); renderCart()">-</button>
                ${item.qty}
                <button onclick="cart[${index}].qty++; renderCart()">+</button>
            </td>
            <td>Rp ${subtotal}</td>
            <td>
                <button onclick="removeItem(${index})">❌</button>
            </td>

            <input type="hidden" name="products[${index}][id]" value="${item.id}">
            <input type="hidden" name="products[${index}][qty]" value="${item.qty}">
        </tr>`;
    });

    document.getElementById('cart').innerHTML = html;
    document.getElementById('total').innerText = total;
}

function clearCart() {
    cart = [];
    renderCart();
}

<button type="button" onclick="clearCart()" class="btn btn-danger w-100 mt-2">
    BATAL
</button>

