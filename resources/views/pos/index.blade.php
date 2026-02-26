@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <h4 class="mb-4">Sistem Kasir (Point of Sales)</h4>

    <form method="POST" action="{{ route('pos.store') }}" id="posForm">
        @csrf

        <div class="row">
            {{-- Bagian Kiri: Daftar Produk (Card View) --}}
            <div class="col-md-7">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        Pilih Produk
                    </div>
                    <div class="card-body">
                        {{-- Search Bar --}}
                        <div class="mb-3">
                            <input type="text" id="productSearch" class="form-control" placeholder="Cari produk...">
                        </div>

                        <div class="row product-list" style="max-height: 600px; overflow-y: auto;">

                            @foreach($categories as $category)

                                @if($category->products->count() > 0)

                                    <div class="col-12 mt-4 mb-3">
                                        <div class="d-flex align-items-center">
                                            <h5 class="text-primary fw-bold mb-0 text-uppercase">
                                                {{ $category->name }}
                                            </h5>
                                            <div class="flex-grow-1 ms-3"
                                                style="border-bottom: 2px solid #0d6efd; opacity: 0.2;"></div>
                                        </div>
                                    </div>

                                    @foreach($category->products as $product)
                                        {{-- Card Produk --}}
                                        <div class="col-md-4 mb-3 product-item" 
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}" 
                                            data-product-category="{{ $product->category->name }}"
                                            data-product-price="{{ $product->price }}"
                                            data-product-stock="{{ $product->stock }}"
                                            data-product-image="{{ $product->image 
                                                ? asset('storage/product_images/'.$product->image) 
                                                : asset('images/default_product.png') }}">
                                            {{-- tambahkan data attribute lainnya --}}
                                            <div class="card h-100 shadow-sm product-card clickable-card border-0" style="transition: transform 0.2s;">
                                                <div class="position-relative">
                                                    <img src="{{ $product->image ? asset('storage/product_images/'.$product->image) : asset('images/default_product.png') }}" 
                                                        class="card-img-top" 
                                                        style="height: 140px; object-fit: cover; border-radius: 8px 8px 0 0;">
                                                    <span class="position-absolute top-0 end-0 badge bg-dark m-2 opacity-75">
                                                        Stok: {{ $product->stock }}
                                                    </span>
                                                </div>
                                                <div class="card-body p-2 text-center">
                                                    <h6 class="card-title mb-1 fw-bold text-dark">{{ $product->name }}</h6>
                                                    <p class="card-text mb-0 text-success fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach 
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Kanan: Keranjang & Info Pelanggan --}}
            <div class="col-md-5">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white">Informasi Pelanggan</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Depan</label>
                                <input type="text" name="first_name" class="form-control" placeholder="Contoh: Leo" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Belakang</label>
                                <input type="text" name="last_name" class="form-control" placeholder="Contoh: Alexander">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Nomor Telepon</label>
                                <input type="text" name="phone" id="phoneInput" class="form-control" placeholder="0812..." required>
                                <div id="phoneWarning" class="text-danger mt-1 small d-none">
                                    ⚠️ Nomor telepon wajib diisi untuk program loyalitas/riwayat!
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">Keranjang Belanja</div>
                    <div class="card-body">
                        <table class="table table-hover align-middle mb-0" id="cartTable" style="table-layout: fixed;">
                            <thead class="table-light">
                            <tr>
                                <th style="width:45%">Produk</th>
                                <th style="width:20%" class="text-center">Qty</th>
                                <th style="width:25%" class="text-end">Subtotal</th>
                                <th style="width:10%" class="text-center"></th>
                            </tr>
                            </thead>
                            <tbody>
                                {{-- Item keranjang akan ditambahkan di sini oleh JavaScript --}}
                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <th colspan="2" class="text-end">Total:</th>
                                    <th id="totalAmount" class="text-end text-primary fs-5">Rp 0</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg shadow">Proses Pembayaran</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Untuk gambar default jika tidak ada gambar produk --}}
<img src="{{ asset('images/default_product.png') }}" style="display:none;" id="defaultProductImage">

<script>
let cartItems = {}; // Menyimpan item di keranjang dengan product_id sebagai key
let rowIndex = 0; // Untuk index input di form

// Fungsi untuk memperbarui tampilan keranjang dan total
function updateCartDisplay() {
    let cartTableBody = document.getElementById('cartTable').getElementsByTagName('tbody')[0];
    cartTableBody.innerHTML = ''; // Kosongkan dulu

    let totalAmount = 0;

    for (let productId in cartItems) {
        let item = cartItems[productId];
        let subtotal = item.quantity * item.price;
        totalAmount += subtotal;

        let row = `
            <tr>
                <td>
                    <input type="hidden" name="items[${rowIndex}][product_id]" value="${item.id}">
                    <input type="hidden" name="items[${rowIndex}][quantity]" class="item-quantity-input" data-product-id="${item.id}" value="${item.quantity}">
                    <div class="d-flex align-items-center">
                        <img src="${item.image}" alt="${item.name}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px;">
                        <div>
                            <strong class="d-block text-truncate" style="max-width:140px">
                                ${item.name}
                            </strong>
                            <small class="text-muted">@ Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</small>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="d-flex justify-content-center align-items-center gap-1">
                        <button type="button"
                            class="btn btn-outline-secondary btn-sm px-2 btn-minus"
                            data-product-id="${item.id}">−</button>

                        <span style="min-width:24px">${item.quantity}</span>

                        <button type="button"
                            class="btn btn-outline-secondary btn-sm px-2 btn-plus"
                            data-product-id="${item.id}">+</button>
                    </div>
                </td>
                <td class="text-end fw-bold">Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</td>
                <td class="text-center">
                    <button type="button"
                        class="btn btn-danger btn-sm px-2 remove-item"
                        title="Hapus item"
                        data-product-id="${item.id}">
                        <i class="bi bi-trash">X</i>
                    </button>
                </td>
            </tr>
        `;
        cartTableBody.insertAdjacentHTML('beforeend', row);
        rowIndex++; // Tambah index untuk setiap item di keranjang
    }

    document.getElementById('totalAmount').innerText = `Rp ${new Intl.NumberFormat('id-ID').format(totalAmount)}`;
    
    // Reset rowIndex setelah semua item diperbarui
    rowIndex = Object.keys(cartItems).length;

    // Tambahkan event listener untuk tombol plus/minus/hapus
    attachCartItemListeners();
}


// Fungsi untuk menambahkan produk ke keranjang
function addToCart(productData) {
    if (cartItems[productData.id]) {
        // Jika produk sudah ada, tambahkan kuantitas
        if (cartItems[productData.id].quantity < productData.stock) {
            cartItems[productData.id].quantity++;
            alertify.success('Kuantitas ' + productData.name + ' ditambahkan!');
        } else {
            alertify.error('Stok ' + productData.name + ' tidak cukup!');
        }
    } else {
        // Jika produk belum ada, tambahkan produk baru
        if (productData.stock > 0) {
            cartItems[productData.id] = {
                id: productData.id,
                name: productData.name,
                price: productData.price,
                stock: productData.stock,
                image: productData.image,
                quantity: 1
            };
            alertify.success(productData.name + ' ditambahkan ke keranjang!');
        } else {
            alertify.error(productData.name + ' tidak memiliki stok!');
        }
    }
    updateCartDisplay();
}

// Fungsi untuk melampirkan event listener ke tombol keranjang
function attachCartItemListeners() {
    // Tombol Plus
    document.querySelectorAll('.btn-plus').forEach(button => {
        button.onclick = function() {
            const productId = this.dataset.productId;
            if (cartItems[productId].quantity < cartItems[productId].stock) {
                cartItems[productId].quantity++;
                updateCartDisplay();
            } else {
                alertify.error('Stok tidak cukup!');
            }
        };
    });

    // Tombol Minus
    document.querySelectorAll('.btn-minus').forEach(button => {
        button.onclick = function() {
            const productId = this.dataset.productId;
            if (cartItems[productId].quantity > 1) {
                cartItems[productId].quantity--;
                updateCartDisplay();
            } else {
                alertify.error('Kuantitas tidak bisa kurang dari 1. Gunakan tombol hapus untuk menghapus item.');
            }
        };
    });

    // Tombol Hapus
    document.querySelectorAll('.remove-item').forEach(button => {
        button.onclick = function() {
            const productId = this.dataset.productId;
            delete cartItems[productId];
            updateCartDisplay();
            alertify.success('Item berhasil dihapus.');
        };
    });
}


// Event listener untuk klik pada card produk
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', function() {
        const productItem = this.closest('.product-item');
        const productData = {
            id: productItem.dataset.productId,
            name: productItem.dataset.productName,
            price: parseFloat(productItem.dataset.productPrice),
            stock: parseInt(productItem.dataset.productStock),
            image: productItem.dataset.productImage
        };
        addToCart(productData);
    });
});

// Event listener untuk search bar
document.getElementById('productSearch').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('.product-item').forEach(item => {
        const productName = item.dataset.productName.toLowerCase();
        const productCategory = item.dataset.productCategory.toLowerCase();
        if (productName.includes(searchTerm) || productCategory.includes(searchTerm)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
    // Sembunyikan/tampilkan header kategori berdasarkan item yang terlihat
    document.querySelectorAll('.col-12.mt-3.mb-2').forEach(header => {
        const nextVisibleItem = header.nextElementSibling;
        if (nextVisibleItem && nextVisibleItem.style.display !== 'none') {
            header.style.display = '';
        } else {
            // Check if there are any visible items after this header
            let hasVisibleItem = false;
            let currentElement = header.nextElementSibling;
            while(currentElement && !currentElement.classList.contains('col-12.mt-3.mb-2')) {
                if (currentElement.style.display !== 'none') {
                    hasVisibleItem = true;
                    break;
                }
                currentElement = currentElement.nextElementSibling;
            }
            if (hasVisibleItem) {
                header.style.display = '';
            } else {
                header.style.display = 'none';
            }
        }
    });
});


// Fungsi validasi sederhana kelas industri (Customer Info)
document.getElementById('posForm').addEventListener('submit', function(e) {
    const phone = document.getElementById('phoneInput').value;
    if (!phone) {
        e.preventDefault();
        document.getElementById('phoneWarning').classList.remove('d-none');
        alertify.error('Mohon lengkapi data nomor telepon pelanggan!');
        return; // Hentikan submit form
    }
    if (Object.keys(cartItems).length === 0) {
        e.preventDefault();
        alertify.error('Keranjang belanja masih kosong!');
        return; // Hentikan submit form
    }

    // Ubah data cartItems menjadi input tersembunyi yang bisa dibaca Laravel
    let hiddenInputsContainer = document.createElement('div');
    hiddenInputsContainer.style.display = 'none';
    let currentItemIndex = 0;
    for (let productId in cartItems) {
        let item = cartItems[productId];
        let productIdInput = document.createElement('input');
        productIdInput.type = 'hidden';
        productIdInput.name = `items[${currentItemIndex}][product_id]`;
        productIdInput.value = item.id;
        hiddenInputsContainer.appendChild(productIdInput);

        let quantityInput = document.createElement('input');
        quantityInput.type = 'hidden';
        quantityInput.name = `items[${currentItemIndex}][quantity]`;
        quantityInput.value = item.quantity;
        hiddenInputsContainer.appendChild(quantityInput);
        currentItemIndex++;
    }
    this.appendChild(hiddenInputsContainer);
});

// Pastikan untuk memasukkan default image jika belum ada
// Di public/images/default_product.png
// Atau tambahkan ke asset() helper
// php artisan storage:link

// Load SweetAlert2 dan AlertifyJS CSS
document.addEventListener('DOMContentLoaded', function() {
    // SweetAlert2 CSS (jika belum ada)
    const swalCss = document.createElement('link');
    swalCss.rel = 'stylesheet';
    swalCss.href = 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css';
    document.head.appendChild(swalCss);

    // AlertifyJS CSS (jika belum ada)
    const alertifyCss = document.createElement('link');
    alertifyCss.rel = 'stylesheet';
    alertifyCss.href = '//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css';
    document.head.appendChild(alertifyCss);

    const alertifyThemeCss = document.createElement('link');
    alertifyThemeCss.rel = 'stylesheet';
    alertifyThemeCss.href = '//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/bootstrap.min.css'; // Atau default.min.css
    document.head.appendChild(alertifyThemeCss);
});

// Load SweetAlert2 dan AlertifyJS JS
document.addEventListener('DOMContentLoaded', function() {
    // SweetAlert2 JS (jika belum ada)
    const swalJs = document.createElement('script');
    swalJs.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
    document.head.appendChild(swalJs);

    // AlertifyJS JS (jika belum ada)
    const alertifyJs = document.createElement('script');
    alertifyJs.src = '//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js';
    document.head.appendChild(alertifyJs);

    alertifyJs.onload = function() {
        // Konfigurasi Alertify
        alertify.set('notifier','position', 'top-right');
        alertify.set('notifier','delay', 3);
    };
});
</script>
@endsection