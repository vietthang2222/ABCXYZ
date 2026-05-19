@extends('layouts.master')

@section('title', 'Tạo đơn hàng')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    * {
        font-family: 'Poppins', sans-serif;
    }

    :root {
        --primary: #FF6B35;
        --primary-light: #FFF0EB;
        --primary-dark: #E55A25;
        --surface: #FFFFFF;
        --surface-2: #F8F9FB;
        --border: #F0F0F0;
        --text-1: #1A1A2E;
        --text-2: #6B7280;
        --text-3: #9CA3AF;
        --success: #10B981;
        --radius: 16px;
        --radius-sm: 10px;
        --shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    body {
        overflow: hidden;
    }

    .pos-create {
        display: flex;
        gap: 0;
        height: calc(100vh - 70px);
        background: var(--surface-2);
        overflow: hidden;
    }

    /* ================= LEFT ================= */

    .pos-left {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        padding: 20px;
        gap: 16px;
    }

    .table-select-wrap {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 16px 20px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .table-select-wrap label {
        font-weight: 600;
        font-size: .875rem;
        color: var(--text-1);
        white-space: nowrap;
    }

    .table-select-wrap select {
        flex: 1;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 10px 14px;
        font-size: .875rem;
        outline: none;
        background: var(--surface-2);
    }

    .menu-search {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 12px 20px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .menu-search input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: .9rem;
    }

    .cat-scroll {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 4px;
        flex-shrink: 0;
    }

    .cat-scroll::-webkit-scrollbar {
        display: none;
    }

    .cat-pill {
        padding: 8px 18px;
        border-radius: 50px;
        font-size: .78rem;
        font-weight: 500;
        white-space: nowrap;
        cursor: pointer;
        border: 1.5px solid var(--border);
        background: var(--surface);
        color: var(--text-2);
        transition: .2s;
        flex-shrink: 0;
    }

    .cat-pill.active,
    .cat-pill:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }

    .products-scroll {
        flex: 1;
        overflow-y: auto;
        padding-right: 4px;
    }

    .products-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .products-scroll::-webkit-scrollbar-thumb {
        background: #ddd;
        border-radius: 20px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 16px;
    }

    .product-card {
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: var(--shadow);
        cursor: pointer;
        transition: .25s;
        position: relative;
        border: 2px solid transparent;
    }

    .product-card:hover {
        transform: translateY(-4px);
        border-color: var(--primary);
        box-shadow: var(--shadow-md);
    }

    /* ===== FIX ẢNH SẢN PHẨM ===== */

    .product-card .img-wrap {
        width: 100%;
        height: 150px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
    }

    .product-card img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .pc-body {
        padding: 12px;
    }

    .pc-name {
        font-size: .88rem;
        font-weight: 600;
        color: var(--text-1);
        margin-bottom: 5px;
        line-height: 1.4;
    }

    .pc-price {
        font-size: .92rem;
        font-weight: 700;
        color: var(--primary);
    }

    .pc-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--primary);
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: .72rem;
        font-weight: 700;
    }

    .product-card.in-cart .pc-badge {
        display: flex;
    }

    /* ================= RIGHT ================= */

    .pos-right {
        width: 370px;
        background: #fff;
        display: flex;
        flex-direction: column;
        box-shadow: -5px 0 20px rgba(0, 0, 0, .05);
        overflow: hidden;
    }

    .right-header {
        padding: 20px;
        border-bottom: 1px solid var(--border);
    }

    .right-header h5 {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
    }

    .right-header p {
        margin: 0;
        margin-top: 4px;
        font-size: .8rem;
        color: var(--text-3);
    }

    .cart-items {
        flex: 1;
        overflow-y: auto;
        padding: 14px;
    }

    .cart-item {
        background: var(--surface-2);
        border-radius: 14px;
        padding: 12px;
        margin-bottom: 12px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    /* ===== ẢNH GIỎ HÀNG ===== */

    .cart-thumb {
        width: 65px;
        height: 65px;
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #eee;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;
    }

    .cart-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .cart-info {
        flex: 1;
    }

    .ci-name {
        font-size: .85rem;
        font-weight: 700;
        color: var(--text-1);
        margin-bottom: 4px;
    }

    .ci-meta {
        font-size: .72rem;
        color: var(--text-3);
        line-height: 1.5;
    }

    .cart-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
    }

    .ci-price {
        font-size: .86rem;
        font-weight: 700;
        color: var(--primary);
    }

    .ci-remove {
        background: none;
        border: none;
        color: #999;
        cursor: pointer;
    }

    .ci-remove:hover {
        color: red;
    }

    .cart-footer {
        padding: 16px;
        border-top: 1px solid var(--border);
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .total-row strong {
        font-size: 1.4rem;
    }

    .btn-submit {
        width: 100%;
        border: none;
        background: var(--primary);
        color: white;
        padding: 14px;
        border-radius: 14px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-submit:hover {
        background: var(--primary-dark);
    }

    .btn-cancel-link {
        display: block;
        text-align: center;
        margin-top: 10px;
        text-decoration: none;
        color: var(--text-3);
    }

    .cart-empty {
        height: 250px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: var(--text-3);
    }

    .cart-empty i {
        font-size: 3rem;
        margin-bottom: 10px;
    }

    /* ================= MODAL ================= */

    .modal-content {
        border: none;
        border-radius: 20px;
    }

    .modal-image-wrap {
        width: 100%;
        height: 230px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 15px;
        border-radius: 16px;
    }

    .modal-content img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .modal-product-name {
        font-size: 1.1rem;
        font-weight: 700;
        margin-top: 14px;
    }

    .modal-product-price {
        color: var(--primary);
        font-weight: 700;
        margin-bottom: 16px;
    }

    .modal-label {
        font-size: .78rem;
        font-weight: 600;
        margin-bottom: 5px;
        display: block;
    }

    .modal-select {
        width: 100%;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 10px;
        margin-bottom: 12px;
    }

    .qty-control {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 16px;
    }

    .qty-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid #eee;
        background: white;
        cursor: pointer;
        font-size: 1.1rem;
    }

    .qty-display {
        min-width: 30px;
        text-align: center;
        font-weight: 700;
    }

    .btn-add-cart {
        width: 100%;
        border: none;
        background: var(--primary);
        color: white;
        padding: 13px;
        border-radius: 14px;
        font-weight: 700;
    }
</style>

<form id="order-form" action="{{ route('staff.orders.store') }}" method="POST">
    @csrf

    <div class="pos-create">

        {{-- LEFT --}}
        <div class="pos-left">

            <div class="table-select-wrap">
                <label>🪑 Bàn:</label>

                <select name="table_id" required>
                    <option value="">-- Chọn bàn --</option>

                    @foreach($tables as $table)
                    <option value="{{ $table->id }}">
                        {{ $table->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="menu-search">
                <i class="bi bi-search"></i>
                <input type="text" id="productSearch" placeholder="Tìm món...">
            </div>

            <div class="cat-scroll">

                <button type="button" class="cat-pill active filter-btn" data-id="all">
                    Tất cả
                </button>

                @foreach($categories as $cat)

                <button type="button" class="cat-pill filter-btn" data-id="{{ $cat->id }}">
                    {{ $cat->name }}
                </button>

                @endforeach

            </div>

            <div class="products-scroll">

                <div class="product-grid">

                    @foreach($products as $product)

                    <div class="product-card product-item" data-category="{{ $product->category_id }}"
                        data-bs-toggle="modal" data-bs-target="#productModal{{ $product->id }}">

                        <div class="img-wrap">

                            <img src="/storage/{{ $product->image }}" alt="{{ $product->name }}"
                                onerror="this.src='https://via.placeholder.com/200x150?text=☕'">

                        </div>

                        <div class="pc-body">
                            <div class="pc-name">
                                {{ $product->name }}
                            </div>

                            <div class="pc-price">
                                {{ number_format($product->price) }}đ
                            </div>
                        </div>

                        <div class="pc-badge" id="badge-{{ $product->id }}">
                            0
                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

        {{-- RIGHT --}}
        <div class="pos-right">

            <div class="right-header">
                <h5>🛒 Đơn hàng</h5>
                <p id="cart-count-label">
                    Chưa có món nào
                </p>
            </div>

            <div class="cart-items" id="order-preview">

                <div class="cart-empty">
                    <i class="bi bi-bag"></i>
                    <p>Chưa chọn món nào</p>
                </div>

            </div>

            <div class="cart-footer">

                <div class="total-row">
                    <span>Tổng cộng</span>
                    <strong id="total-price">0₫</strong>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-circle me-2"></i>
                    Tạo đơn
                </button>

                <a href="{{ route('staff.orders.index') }}" class="btn-cancel-link">
                    ← Huỷ
                </a>

            </div>

        </div>

    </div>

    <div id="items-container"></div>

    {{-- MODALS --}}
    @foreach($products as $product)

    <div class="modal fade" id="productModal{{ $product->id }}" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered" style="max-width:420px">

            <div class="modal-content p-4">

                <div class="modal-image-wrap">

                    <img src="/storage/{{ $product->image }}" alt="{{ $product->name }}"
                        onerror="this.src='https://via.placeholder.com/300x220?text=☕'">

                </div>

                <div class="modal-product-name">
                    {{ $product->name }}
                </div>

                <div class="modal-product-price">
                    {{ number_format($product->price) }}đ
                </div>

                <label class="modal-label">Size</label>

                <select class="modal-select size">

                    @foreach($product->sizes as $s)

                    <option value="{{ $s->id }}" data-price="{{ $s->price }}">

                        {{ $s->size }}

                        @if($s->price > 0)
                        (+{{ number_format($s->price) }}đ)
                        @endif

                    </option>

                    @endforeach

                </select>
                @php
                $hasSugar = $product->ingredients
                ->contains('type', 'sugar');

                $hasIce = $product->ingredients
                ->contains('type', 'ice');
                @endphp

                @if($hasSugar)

                <label class="modal-label">
                    Đường
                </label>

                <select class="modal-select sugar">

                    <option value="0">
                        0% đường
                    </option>

                    <option value="50">
                        50% đường
                    </option>

                    <option value="75">
                        75% đường
                    </option>

                    <option value="100" selected>
                        100% đường
                    </option>

                </select>

                @endif

                @if($hasIce)

                <label class="modal-label">
                    Đá
                </label>

                <select class="modal-select ice">

                    <option value="0">
                        0% đá
                    </option>

                    <option value="50">
                        50% đá
                    </option>

                    <option value="75">
                        75% đá
                    </option>

                    <option value="100" selected>
                        100% đá
                    </option>

                </select>

                @endif

                <label class="modal-label">Số lượng</label>

                <div class="qty-control">

                    <button type="button" class="qty-btn" onclick="changeQty(this,-1)">
                        −
                    </button>

                    <span class="qty-display qty">
                        1
                    </span>

                    <button type="button" class="qty-btn" onclick="changeQty(this,1)">
                        +
                    </button>

                </div>

                <button type="button" class="btn-add-cart add-to-cart" data-id="{{ $product->id }}"
                    data-name="{{ $product->name }}" data-price="{{ $product->price }}"
                    data-image="/storage/{{ $product->image }}">

                    <i class="bi bi-plus-circle me-2"></i>
                    Thêm vào đơn

                </button>

            </div>

        </div>

    </div>

    @endforeach

</form>

<script>
    let cart = [];

    function changeQty(btn, delta) {
        const qtyEl = btn.parentElement.querySelector('.qty-display');

        let value = parseInt(qtyEl.textContent);

        value += delta;

        if (value < 1) {
            value = 1;
        }

        qtyEl.textContent = value;
    }

    // FILTER CATEGORY

    document.querySelectorAll('.filter-btn').forEach(btn => {

        btn.onclick = function() {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('active');
            });

            this.classList.add('active');

            const id = this.dataset.id;

            document.querySelectorAll('.product-item').forEach(product => {

                if (id === 'all') {
                    product.style.display = '';
                } else {
                    product.style.display =
                        product.dataset.category == id ?
                        '' :
                        'none';
                }

            });
        };

    });

    // SEARCH

    document.getElementById('productSearch')
        .addEventListener('input', function() {

            const keyword = this.value.toLowerCase();

            document.querySelectorAll('.product-item').forEach(product => {

                const name = product
                    .querySelector('.pc-name')
                    .textContent
                    .toLowerCase();

                product.style.display =
                    name.includes(keyword) ?
                    '' :
                    'none';

            });

        });

    // ADD TO CART

    document.querySelectorAll('.add-to-cart').forEach(button => {

        button.onclick = function() {
            const modal = this.closest('.modal');

            const sizeSelect =
                modal.querySelector('.size');

            const selectedSize =
                sizeSelect.selectedOptions[0];

            const item = {

                product_id: this.dataset.id,

                name: this.dataset.name,

                image: this.dataset.image,

                base_price: parseInt(this.dataset.price),

                size_id: selectedSize.value,

                size: selectedSize.text,

                extra: parseInt(
                    selectedSize.dataset.price || 0
                ),

                sugar: modal.querySelector('.sugar') ?
                    modal.querySelector('.sugar').value : 100,

                ice: modal.querySelector('.ice') ?
                    modal.querySelector('.ice').value : 100,

                qty: parseInt(
                    modal.querySelector('.qty-display').textContent
                )

            };

            cart.push(item);

            updatePreview();

            bootstrap.Modal
                .getInstance(modal)
                .hide();

            modal.querySelector('.qty-display').textContent = '1';
        };

    });

    // UPDATE PREVIEW

    function updatePreview() {
        const preview =
            document.getElementById('order-preview');

        const totalEl =
            document.getElementById('total-price');

        const itemsContainer =
            document.getElementById('items-container');

        const countLabel =
            document.getElementById('cart-count-label');

        let html = '';

        let inputs = '';

        let total = 0;

        document.querySelectorAll('.pc-badge').forEach(badge => {

            badge.textContent = '0';

            badge.parentElement.classList.remove('in-cart');

        });

        cart.forEach((item, index) => {

            const itemPrice =
                item.base_price + item.extra;

            const itemTotal =
                itemPrice * item.qty;

            total += itemTotal;

            html += `
                <div class="cart-item">

                    <div class="cart-thumb">

                        <img src="${item.image}"
                             onerror="this.src='https://via.placeholder.com/80x80?text=☕'">

                    </div>

                    <div class="cart-info">

                        <div class="ci-name">
                            ${item.name}
                        </div>

                        <div class="ci-meta">
                            ${item.size}
                            ${item.sugar != 100 ? '· Đường ' + item.sugar + '%' : ''}
                            ${item.ice != 100 ? '· Đá ' + item.ice + '%' : ''}
                            · x${item.qty}
                        </div>

                    </div>

                    <div class="cart-right">

                        <div class="ci-price">
                            ${itemTotal.toLocaleString()}đ
                        </div>

                        <button type="button"
                                class="ci-remove"
                                onclick="removeItem(${index})">

                            <i class="bi bi-x-lg"></i>

                        </button>

                    </div>

                </div>
            `;

            inputs += `
                <input type="hidden"
                       name="items[${index}][product_id]"
                       value="${item.product_id}">

                <input type="hidden"
                       name="items[${index}][size_id]"
                       value="${item.size_id}">

                <input type="hidden"
                       name="items[${index}][sugar]"
                       value="${item.sugar}">

                <input type="hidden"
                       name="items[${index}][ice]"
                       value="${item.ice}">

                <input type="hidden"
                       name="items[${index}][qty]"
                       value="${item.qty}">
            `;

            const badge =
                document.getElementById(
                    'badge-' + item.product_id
                );

            if (badge) {
                const totalQty =
                    cart
                    .filter(c => c.product_id == item.product_id)
                    .reduce((a, b) => a + b.qty, 0);

                badge.textContent = totalQty;

                badge.parentElement.classList.add('in-cart');
            }

        });

        if (cart.length === 0) {
            preview.innerHTML = `
                <div class="cart-empty">
                    <i class="bi bi-bag"></i>
                    <p>Chưa chọn món nào</p>
                </div>
            `;
        } else {
            preview.innerHTML = html;
        }

        itemsContainer.innerHTML = inputs;

        totalEl.textContent =
            total.toLocaleString() + '₫';

        if (cart.length > 0) {
            const totalItems =
                cart.reduce((a, b) => a + b.qty, 0);

            countLabel.textContent =
                cart.length +
                ' loại · ' +
                totalItems +
                ' món';
        } else {
            countLabel.textContent =
                'Chưa có món nào';
        }
    }

    // REMOVE ITEM

    function removeItem(index) {
        cart.splice(index, 1);

        updatePreview();
    }
</script>

@endsection