@extends('layouts.master')

@section('title', 'Sửa đơn #' . $order->id)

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

    .table-info-bar {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 14px 20px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-info-bar .ti-label {
        font-size: .75rem;
        font-weight: 600;
        color: var(--text-3);
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .table-info-bar .ti-name {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-1);
    }

    .edit-badge {
        background: var(--primary-light);
        color: var(--primary);
        font-size: .72rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 50px;
        margin-left: auto;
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
        font-family: 'Poppins', sans-serif;
        font-size: .9rem;
        color: var(--text-1);
    }

    .menu-search input::placeholder {
        color: var(--text-3);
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
        padding: 7px 18px;
        border-radius: 50px;
        font-size: .78rem;
        font-weight: 500;
        white-space: nowrap;
        cursor: pointer;
        border: 1.5px solid var(--border);
        background: var(--surface);
        color: var(--text-2);
        transition: all .2s;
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
        width: 4px;
    }

    .products-scroll::-webkit-scrollbar-thumb {
        background: var(--border);
        border-radius: 10px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 16px;
    }

    .product-card {
        background: var(--surface);
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        cursor: pointer;
        transition: transform .2s, box-shadow .2s;
        border: 2px solid transparent;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary);
    }

    .product-card img {
        width: 100%;
        height: 170px;
        object-fit: contain;
        background: #fff;
        padding: 10px;
        display: block;
    }

    .product-card .pc-body {
        padding: 10px 12px 14px;
    }

    .product-card .pc-name {
        font-size: .86rem;
        font-weight: 600;
        color: var(--text-1);
        margin-bottom: 4px;
        line-height: 1.4;
    }

    .product-card .pc-price {
        font-size: .82rem;
        font-weight: 700;
        color: var(--primary);
    }

    .product-card .pc-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: var(--primary);
        color: #fff;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: .7rem;
        font-weight: 700;
    }

    .product-card.in-cart .pc-badge {
        display: flex;
    }

    /* ================= RIGHT ================= */

    .pos-right {
        width: 390px;
        flex-shrink: 0;
        background: var(--surface);
        display: flex;
        flex-direction: column;
        box-shadow: -4px 0 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .right-header {
        padding: 20px 24px 16px;
        border-bottom: 1px solid var(--border);
    }

    .right-header h5 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-1);
        margin: 0;
    }

    .right-header p {
        font-size: .78rem;
        color: var(--text-3);
        margin: 0;
    }

    .cart-items {
        flex: 1;
        overflow-y: auto;
        padding: 12px 16px;
    }

    .cart-item {
        background: var(--surface-2);
        border-radius: var(--radius-sm);
        padding: 12px;
        margin-bottom: 10px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .cart-product-image {
        width: 75px;
        min-width: 75px;
        max-width: 75px;
        height: 75px;
        border-radius: 14px;
        object-fit: contain;
        background: #fff;
        border: 1px solid #eee;
        padding: 6px;
    }

    .ci-name {
        font-size: .85rem;
        font-weight: 700;
        color: var(--text-1);
        margin-bottom: 3px;
    }

    .ci-meta {
        font-size: .73rem;
        color: var(--text-3);
        line-height: 1.5;
    }

    .ci-price {
        font-size: .84rem;
        font-weight: 700;
        color: var(--primary);
        white-space: nowrap;
    }

    .ci-remove {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-3);
        font-size: .85rem;
        transition: .2s;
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
        margin-bottom: 14px;
    }

    .total-row span {
        font-size: .9rem;
        color: var(--text-2);
    }

    .total-row strong {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text-1);
    }

    .btn-submit {
        width: 100%;
        padding: 14px;
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: var(--radius);
        font-size: .95rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-submit:hover {
        background: var(--primary-dark);
    }

    .btn-cancel-link {
        display: block;
        text-align: center;
        margin-top: 10px;
        font-size: .82rem;
        color: var(--text-3);
        text-decoration: none;
    }

    .btn-cancel-link:hover {
        color: var(--primary);
    }

    /* ================= MODAL ================= */

    .modal-content {
        border: none;
        border-radius: var(--radius);
        box-shadow: var(--shadow-md);
    }

    .modal-content img {
        width: 100%;
        height: 240px;
        object-fit: contain;
        background: #fff;
        padding: 12px;
        border-radius: var(--radius-sm);
    }

    .modal-product-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-1);
        margin: 12px 0 2px;
    }

    .modal-product-price {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 16px;
    }

    .modal-label {
        font-size: .78rem;
        font-weight: 600;
        color: var(--text-2);
        margin-bottom: 4px;
        display: block;
        text-transform: uppercase;
    }

    .modal-select {
        width: 100%;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 8px 12px;
        font-size: .875rem;
        margin-bottom: 12px;
    }

    .qty-control {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .qty-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1.5px solid var(--border);
        background: var(--surface);
        font-size: 1.1rem;
        cursor: pointer;
    }

    .qty-display {
        font-size: 1rem;
        font-weight: 700;
        min-width: 30px;
        text-align: center;
    }

    .btn-add-cart {
        width: 100%;
        padding: 12px;
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: var(--radius-sm);
        font-size: .9rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-add-cart:hover {
        background: var(--primary-dark);
    }
</style>

<form id="order-form" action="{{ route('staff.orders.update', $order->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="pos-create">

        {{-- LEFT --}}
        <div class="pos-left">

            <div class="table-info-bar">
                <div>
                    <div class="ti-label">Bàn hiện tại</div>
                    <div class="ti-name">
                        🪑 {{ $order->table->name ?? 'Không có' }}
                    </div>
                </div>

                <span class="edit-badge">
                    ✏️ Đang chỉnh sửa đơn #{{ $order->id }}
                </span>
            </div>

            <div class="menu-search">
                <i class="bi bi-search"></i>

                <input type="text" id="productSearch" placeholder="Tìm thêm món...">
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

                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            onerror="this.src='https://via.placeholder.com/300x300?text=☕'">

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

                <h5>
                    🛒 Đơn hàng #{{ $order->id }}
                </h5>

                <p id="cart-count-label">
                    Đang tải...
                </p>

            </div>

            <div class="cart-items" id="order-preview">

                <div class="cart-empty">
                    <i class="bi bi-bag"></i>
                    <p>Đang tải món...</p>
                </div>

            </div>

            <div class="cart-footer">

                <div class="total-row">

                    <span>Tổng cộng</span>

                    <strong id="total-price">
                        0₫
                    </strong>

                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-circle me-2"></i>
                    Cập nhật đơn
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

                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                    onerror="this.src='https://via.placeholder.com/400x300?text=☕'">

                <div class="modal-product-name">
                    {{ $product->name }}
                </div>

                <div class="modal-product-price">
                    {{ number_format($product->price) }}đ
                </div>

                <label class="modal-label">
                    Size
                </label>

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

                <label class="modal-label">
                    Đường
                </label>

                <select class="modal-select sugar">
                    <option value="Không">Không đường</option>
                    <option value="Ít">Ít đường</option>
                    <option value="Nhiều">Nhiều đường</option>
                </select>

                <label class="modal-label">
                    Đá
                </label>

                <select class="modal-select ice">
                    <option value="Không">Không đá</option>
                    <option value="Ít">Ít đá</option>
                    <option value="Nhiều">Nhiều đá</option>
                </select>

                <label class="modal-label">
                    Số lượng
                </label>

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
                    data-name="{{ $product->name }}" data-image="{{ asset('storage/' . $product->image) }}"
                    data-price="{{ $product->price }}">
                    <i class="bi bi-plus-circle me-2"></i>
                    Thêm vào đơn
                </button>

            </div>

        </div>

    </div>

    @endforeach

</form>

<script id="initial-cart-data" type="application/json">
    {
        !!json_encode(
            $order - > items - > map(function($item) {

                return [

                    'product_id' => $item - > product_id,

                    'name' => $item - > product - > name,

                    'image' => asset('storage/'.$item - > product - > image),

                    'base_price' => (int) $item - > product - > price,

                    'size' => $item - > size,

                    'size_id' => $item - > size_id,

                    'extra' => (int)($item - > price - $item - > product - > price),

                    'sugar' => $item - > sugar,

                    'ice' => $item - > ice,

                    'qty' => (int) $item - > quantity

                ];

            }) - > values()
        ) !!
    }
</script>

<script>
    let cart = [];

    try {

        const rawCartData = document
            .getElementById('initial-cart-data')
            .textContent
            .trim();

        console.log(rawCartData);

        cart = JSON.parse(rawCartData);

    } catch (error) {

        console.log('JSON ERROR:', error);

        cart = [];

    }

    function changeQty(btn, delta) {

        const qtyEl = btn.parentElement.querySelector('.qty-display');

        let value = parseInt(qtyEl.textContent);

        value += delta;

        if (value < 1) {
            value = 1;
        }

        qtyEl.textContent = value;
    }

    document.querySelectorAll('.filter-btn').forEach(btn => {

        btn.onclick = function() {

            document.querySelectorAll('.filter-btn').forEach(b => {

                b.classList.remove('active');

            });

            this.classList.add('active');

            const categoryId = this.dataset.id;

            document.querySelectorAll('.product-item').forEach(product => {

                if (
                    categoryId === 'all' ||
                    product.dataset.category == categoryId
                ) {

                    product.style.display = '';

                } else {

                    product.style.display = 'none';

                }

            });

        };

    });

    document.getElementById('productSearch')
        .addEventListener('input', function() {

            const keyword = this.value.toLowerCase();

            document.querySelectorAll('.product-item').forEach(product => {

                const productName = product
                    .querySelector('.pc-name')
                    .textContent
                    .toLowerCase();

                if (productName.includes(keyword)) {

                    product.style.display = '';

                } else {

                    product.style.display = 'none';

                }

            });

        });

    document.querySelectorAll('.add-to-cart').forEach(button => {

        button.onclick = function() {

            const modal = this.closest('.modal');

            const sizeOption = modal
                .querySelector('.size')
                .selectedOptions[0];

            cart.push({

                product_id: this.dataset.id,

                name: this.dataset.name,

                image: this.dataset.image,

                base_price: parseInt(this.dataset.price),

                size_id: sizeOption.value,

                size: sizeOption.text,

                extra: parseInt(sizeOption.dataset.price || 0),

                sugar: modal.querySelector('.sugar').value,

                ice: modal.querySelector('.ice').value,

                qty: parseInt(
                    modal.querySelector('.qty-display').textContent
                )

            });

            updatePreview();

            bootstrap.Modal
                .getInstance(modal)
                .hide();

            modal.querySelector('.qty-display').textContent = '1';

        };

    });

    function updatePreview() {

        const preview = document.getElementById('order-preview');

        const totalElement = document.getElementById('total-price');

        const itemsContainer = document.getElementById('items-container');

        const countLabel = document.getElementById('cart-count-label');

        let html = '';

        let hiddenInputs = '';

        let total = 0;

        document.querySelectorAll('.pc-badge').forEach(badge => {

            badge.textContent = '0';

            badge.parentElement.classList.remove('in-cart');

        });

        cart.forEach((item, index) => {

            const price = item.base_price + item.extra;

            total += price * item.qty;

            html += `
                <div class="cart-item">

                    <img
                        src="${item.image}"
                        class="cart-product-image"
                        onerror="this.src='https://via.placeholder.com/80x80?text=☕'"
                    >

                    <div style="flex:1;min-width:0;">

                        <div class="ci-name">
                            ${item.name}
                        </div>

                        <div class="ci-meta">
                            ${item.size}
                            · ${item.sugar}
                            · ${item.ice}
                            · x${item.qty}
                        </div>

                    </div>

                    <div style="
                        display:flex;
                        flex-direction:column;
                        align-items:flex-end;
                        gap:6px;
                    ">

                        <span class="ci-price">
                            ${(price * item.qty).toLocaleString()}đ
                        </span>

                        <button
                            type="button"
                            class="ci-remove"
                            onclick="removeItem(${index})"
                        >
                            <i class="bi bi-x-lg"></i>
                        </button>

                    </div>

                </div>
            `;

            hiddenInputs += `
                <input
                    type="hidden"
                    name="items[${index}][product_id]"
                    value="${item.product_id}"
                >

                <input
                    type="hidden"
                    name="items[${index}][size_id]"
                    value="${item.size_id}"
                >

                <input
                    type="hidden"
                    name="items[${index}][sugar]"
                    value="${item.sugar}"
                >

                <input
                    type="hidden"
                    name="items[${index}][ice]"
                    value="${item.ice}"
                >

                <input
                    type="hidden"
                    name="items[${index}][qty]"
                    value="${item.qty}"
                >
            `;

            const badge = document.getElementById(
                'badge-' + item.product_id
            );

            if (badge) {

                const totalQty = cart
                    .filter(c => c.product_id == item.product_id)
                    .reduce((a, b) => a + b.qty, 0);

                badge.textContent = totalQty;

                badge.parentElement.classList.add('in-cart');

            }

        });

        if (html === '') {

            html = `
                <div class="cart-empty">
                    <i class="bi bi-bag"></i>
                    <p>Chưa có món nào</p>
                </div>
            `;

        }

        preview.innerHTML = html;

        itemsContainer.innerHTML = hiddenInputs;

        totalElement.textContent =
            total.toLocaleString() + '₫';

        if (cart.length > 0) {

            const totalItems = cart.reduce((a, b) => {

                return a + b.qty;

            }, 0);

            countLabel.textContent =
                `${cart.length} loại · ${totalItems} món`;

        } else {

            countLabel.textContent = 'Chưa có món';

        }

    }

    function removeItem(index) {

        cart.splice(index, 1);

        updatePreview();

    }

    updatePreview();
</script>

@endsection