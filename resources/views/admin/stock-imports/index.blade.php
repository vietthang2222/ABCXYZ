@extends('layouts.master')

@section('title', 'Nhập hàng')

@section('content')

<style>
    :root {
        --primary: #FF6B35;
        --primary-light: #FFF1EB;
        --surface: #fff;
        --surface-2: #f8f9fb;
        --border: #ececec;
        --text: #1f2937;
        --text-2: #6b7280;
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --radius: 18px;
        --radius-sm: 12px;
        --shadow: 0 4px 18px rgba(0, 0, 0, .06);
    }

    .stock-wrap {
        padding: 24px;
        background: #f6f7fb;
        min-height: 100vh;
    }

    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .page-title {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--text);
        margin: 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 18px;
        box-shadow: var(--shadow);
    }

    .stat-label {
        font-size: .78rem;
        color: var(--text-2);
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text);
    }

    .card-box {
        background: var(--surface);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .card-head {
        padding: 18px 22px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-head h5 {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: var(--text);
    }

    .card-body {
        padding: 22px;
    }

    .form-label {
        font-size: .82rem;
        font-weight: 600;
        margin-bottom: 7px;
        color: var(--text);
    }

    .form-control,
    .form-select {
        border: 1.5px solid var(--border);
        border-radius: 12px;
        padding: 12px 14px;
        font-size: .9rem;
        transition: .2s;
        box-shadow: none !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary);
    }

    .btn-import {
        background: var(--success);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-import:hover {
        opacity: .92;
    }

    .preview-box {
        background: var(--primary-light);
        border-radius: 14px;
        padding: 16px;
        margin-top: 18px;
    }

    .preview-label {
        font-size: .8rem;
        color: var(--text-2);
        margin-bottom: 4px;
    }

    .preview-value {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--primary);
    }

    .table {
        margin: 0;
    }

    .table thead th {
        background: var(--surface-2);
        color: var(--text-2);
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        border: none;
        padding: 14px;
    }

    .table tbody td {
        padding: 16px 14px;
        vertical-align: middle;
        border-color: #f1f1f1;
        font-size: .88rem;
    }

    .ingredient-badge {
        background: var(--primary-light);
        color: var(--primary);
        padding: 5px 10px;
        border-radius: 999px;
        font-size: .75rem;
        font-weight: 700;
    }

    .money {
        font-weight: 700;
        color: var(--success);
    }

    .unit-price {
        font-size: .82rem;
        color: var(--text-2);
    }

    .empty-box {
        text-align: center;
        padding: 50px 20px;
        color: var(--text-2);
    }

    @media(max-width:992px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media(max-width:768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="stock-wrap">

    {{-- HEADER --}}
    <div class="page-head">

        <div>
            <h3 class="page-title">
                📦 Nhập hàng / Quản lý kho
            </h3>

            <div style="color:var(--text-2);font-size:.88rem">
                Theo dõi nhập kho và giá vốn nguyên liệu
            </div>
        </div>

    </div>

    {{-- STATS --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-label">Tổng lần nhập</div>
            <div class="stat-value">
                {{ $imports->count() }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Tổng tiền nhập</div>
            <div class="stat-value">
                {{ number_format($imports->sum('total_price'),0,',','.') }}₫
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Nguyên liệu</div>
            <div class="stat-value">
                {{ $ingredients->count() }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Nhập gần nhất</div>
            <div class="stat-value" style="font-size:1rem">
                {{ $imports->first()?->created_at?->format('d/m/Y') ?? '---' }}
            </div>
        </div>

    </div>

    {{-- FORM --}}
    <div class="card-box">

        <div class="card-head">

            <h5>
                ➕ Nhập nguyên liệu
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('admin.stock-imports.store') }}" method="POST">

                @csrf

                <div class="row g-3">

                    {{-- NGUYÊN LIỆU --}}
                    <div class="col-lg-4">

                        <label class="form-label">
                            Nguyên liệu
                        </label>

                        <select name="ingredient_id" class="form-select" required>

                            <option value="">
                                -- Chọn nguyên liệu --
                            </option>

                            @foreach($ingredients as $ingredient)

                            <option value="{{ $ingredient->id }}" data-unit="{{ $ingredient->unit }}">

                                {{ $ingredient->name }}

                                @if($ingredient->supplier)
                                - {{ $ingredient->supplier->name }}
                                @endif

                                (còn {{ $ingredient->stock }} {{ $ingredient->unit }})

                            </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- SỐ LƯỢNG --}}
                    <div class="col-lg-3">

                        <label class="form-label">
                            Số lượng nhập
                        </label>

                        <div class="d-flex gap-2">

                            <input type="number" step="0.1" min="0.1" name="quantity" id="quantity" class="form-control"
                                placeholder="VD: 1" required>

                            <select name="import_unit" id="import_unit" class="form-select" style="max-width:120px">
                                <option value="g">g</option>
                                <option value="kg">kg</option>

                                <option value="ml">ml</option>
                                <option value="l">lít</option>
                            </select>

                        </div>

                    </div>

                    {{-- TỔNG TIỀN --}}
                    <div class="col-lg-3">

                        <label class="form-label">
                            Tổng tiền nhập
                        </label>

                        <input type="number" min="0" step="1000" name="total_price" id="total_price"
                            class="form-control" placeholder="VD: 300000" required>

                    </div>

                    {{-- BTN --}}
                    <div class="col-lg-2 d-flex align-items-end">

                        <button class="btn-import w-100">

                            📥 Nhập hàng

                        </button>

                    </div>

                </div>

                {{-- PREVIEW --}}
                <div class="preview-box">

                    <div class="preview-label">
                        Giá vốn / đơn vị gốc
                    </div>

                    <div class="preview-value" id="previewPrice">
                        0₫
                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- LỊCH SỬ --}}
    <div class="card-box">

        <div class="card-head">

            <h5>
                🕒 Lịch sử nhập hàng
            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Nguyên liệu</th>
                            <th>Nhà cung cấp</th>
                            <th>Số lượng</th>
                            <th>Tổng tiền</th>
                            <th>Giá / đơn vị</th>
                            <th>Ngày nhập</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($imports as $import)

                        @php

                        $displayQty = $import->quantity;

                        $displayUnit = $import->ingredient->unit;

                        if($displayUnit == 'g' && $displayQty >= 1000){
                        $displayQty = $displayQty / 1000;
                        $displayUnit = 'kg';
                        }

                        if($displayUnit == 'ml' && $displayQty >= 1000){
                        $displayQty = $displayQty / 1000;
                        $displayUnit = 'lít';
                        }

                        @endphp

                        <tr>

                            <td>
                                #{{ $import->id }}
                            </td>

                            <td>

                                <div style="display:flex;flex-direction:column;gap:5px">

                                    <strong>
                                        {{ $import->ingredient->name }}
                                    </strong>

                                    <span class="ingredient-badge">
                                        {{ $import->ingredient->type }}
                                    </span>

                                </div>

                            </td>

                            <td>

                                {{
                                    $import->ingredient->supplier->name
                                    ?? '---'
                                }}

                            </td>

                            <td>

                                <strong>
                                    {{ $displayQty }}
                                </strong>

                                {{ $displayUnit }}

                            </td>

                            <td class="money">

                                {{ number_format($import->total_price,0,',','.') }}₫

                            </td>

                            <td>

                                <div class="unit-price">

                                    {{ number_format($import->total_price / $import->quantity,0,',','.') }}₫
                                    /
                                    {{ $import->ingredient->unit }}

                                </div>

                            </td>

                            <td>

                                {{ $import->created_at->format('d/m/Y H:i') }}

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="7">

                                <div class="empty-box">

                                    📦 Chưa có lịch sử nhập hàng

                                </div>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>
    const qtyInput = document.getElementById('quantity');

    const totalInput = document.getElementById('total_price');

    const unitInput = document.getElementById('import_unit');

    const preview = document.getElementById('previewPrice');

    function calcPrice() {

        let qty = parseFloat(qtyInput.value) || 0;

        const total = parseFloat(totalInput.value) || 0;

        const unit = unitInput.value;

        if (qty <= 0) {

            preview.innerText = '0₫';

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Giá theo đơn vị người dùng nhập
        |--------------------------------------------------------------------------
        */

        const inputUnitPrice = total / qty;

        /*
        |--------------------------------------------------------------------------
        | Convert về đơn vị gốc
        |--------------------------------------------------------------------------
        */

        let baseQty = qty;

        if (unit === 'kg') {
            baseQty = qty * 1000;
        }

        if (unit === 'l') {
            baseQty = qty * 1000;
        }

        /*
        |--------------------------------------------------------------------------
        | Giá theo đơn vị gốc
        |--------------------------------------------------------------------------
        */

        const baseUnitPrice = total / baseQty;

        /*
        |--------------------------------------------------------------------------
        | Hiển thị
        |--------------------------------------------------------------------------
        */

        let baseUnit = 'g';

        if (unit === 'ml' || unit === 'l') {
            baseUnit = 'ml';
        }

        preview.innerHTML =
            Math.round(inputUnitPrice).toLocaleString('vi-VN') +
            '₫ / ' +
            unit +
            '<br><small style="font-size:14px;color:#666">' +
            '(= ' +
            Math.round(baseUnitPrice).toLocaleString('vi-VN') +
            '₫ / ' +
            baseUnit +
            ')</small>';
    }

    qtyInput.addEventListener('input', calcPrice);

    totalInput.addEventListener('input', calcPrice);

    unitInput.addEventListener('change', calcPrice);
</script>

@endsection