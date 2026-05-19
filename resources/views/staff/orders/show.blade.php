@extends('layouts.master')

@section('title', 'Chi tiết đơn #' . $order->id)

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('staff.orders.index') }}" style="color:var(--primary);text-decoration:none">Đơn hàng</a>
</li>
<li class="breadcrumb-item active">Đơn #{{ $order->id }}</li>
@endsection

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
        --success-light: #ECFDF5;
        --warning: #F59E0B;
        --warning-light: #FFFBEB;
        --danger: #EF4444;
        --danger-light: #FEF2F2;
        --radius: 16px;
        --radius-sm: 10px;
        --shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .show-wrap {
        background: var(--surface-2);
        min-height: 100vh;
        padding: 24px;
    }

    .show-grid {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 20px;
    }

    /* Cards */
    .pos-card {
        background: var(--surface);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        margin-bottom: 16px;
    }

    .pos-card-head {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .pos-card-head h5 {
        font-size: .95rem;
        font-weight: 700;
        color: var(--text-1);
        margin: 0;
    }

    .pos-card-body {
        padding: 20px 24px;
    }

    /* Status badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: .8rem;
        font-weight: 600;
    }

    .status-pending {
        background: var(--warning-light);
        color: var(--warning);
    }

    .status-paid {
        background: var(--success-light);
        color: var(--success);
    }

    .status-cancelled {
        background: var(--danger-light);
        color: var(--danger);
    }

    /* Cancel reason */
    .cancel-reason {
        margin: 0 20px 16px;
        padding: 14px 16px;
        background: var(--danger-light);
        border-radius: var(--radius-sm);
        font-size: .84rem;
        color: var(--danger);
        border-left: 3px solid var(--danger);
    }

    /* Items table */
    .items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .items-table thead th {
        padding: 10px 16px;
        font-size: .72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: var(--text-3);
        background: var(--surface-2);
        border-bottom: 1px solid var(--border);
    }

    .items-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .15s;
    }

    .items-table tbody tr:last-child {
        border-bottom: none;
    }

    .items-table tbody tr:hover {
        background: var(--surface-2);
    }

    .items-table td {
        padding: 14px 16px;
        font-size: .85rem;
        vertical-align: middle;
    }

    .item-thumb {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
    }

    .item-thumb-placeholder {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .item-name {
        font-weight: 600;
        color: var(--text-1);
        font-size: .875rem;
    }

    .item-cat {
        font-size: .72rem;
        color: var(--text-3);
    }

    .item-meta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .item-meta span {
        font-size: .72rem;
        color: var(--text-2);
        background: var(--surface-2);
        padding: 2px 8px;
        border-radius: 50px;
    }

    .qty-chip {
        background: var(--primary-light);
        color: var(--primary);
        font-weight: 700;
        font-size: .82rem;
        padding: 4px 14px;
        border-radius: 50px;
    }

    .item-unit-price {
        color: var(--text-2);
        font-size: .85rem;
    }

    .item-total {
        font-weight: 700;
        font-size: .9rem;
        color: var(--text-1);
    }

    .tfoot-row td {
        padding: 16px 16px;
        border-top: 2px solid var(--border);
    }

    .grand-total {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--primary);
    }

    /* Action buttons */
    .actions-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .act-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        border-radius: var(--radius-sm);
        font-size: .83rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        border: none;
        transition: all .15s;
    }

    .act-btn:hover {
        transform: translateY(-1px);
    }

    .act-back {
        background: var(--surface);
        border: 1.5px solid var(--border);
        color: var(--text-2);
    }

    .act-back:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .act-pay {
        background: var(--success);
        color: #fff;
    }

    .act-pay:hover {
        background: #0ea370;
        color: #fff;
    }

    .act-edit {
        background: var(--primary-light);
        color: var(--primary);
    }

    .act-edit:hover {
        background: var(--primary);
        color: #fff;
    }

    .act-cancel {
        background: var(--danger-light);
        color: var(--danger);
    }

    .act-cancel:hover {
        background: var(--danger);
        color: #fff;
    }

    .act-print {
        background: var(--surface-2);
        border: 1.5px solid var(--border);
        color: var(--text-2);
    }

    .act-print:hover {
        border-color: var(--text-2);
        color: var(--text-1);
    }

    .act-disabled {
        opacity: .4;
        pointer-events: none;
    }

    /* Info card */
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px dashed var(--border);
        font-size: .875rem;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-row span {
        color: var(--text-2);
    }

    .info-row strong {
        color: var(--text-1);
        font-weight: 600;
    }

    /* modal */
    .modal-content {
        border: none;
        border-radius: var(--radius);
    }

    .modal-content textarea {
        width: 100%;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 10px 14px;
        font-family: 'Poppins', sans-serif;
        font-size: .875rem;
        outline: none;
        resize: vertical;
        transition: border-color .2s;
    }

    .modal-content textarea:focus {
        border-color: var(--danger);
    }

    .btn-confirm-cancel {
        background: var(--danger);
        color: #fff;
        border: none;
        border-radius: var(--radius-sm);
        padding: 9px 20px;
        font-family: 'Poppins', sans-serif;
        font-size: .85rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s;
    }

    .btn-confirm-cancel:hover {
        background: #dc2626;
    }

    @media(max-width:992px) {
        .show-grid {
            grid-template-columns: 1fr;
        }
    }

    @media print {

        .actions-row,
        .pos-card:last-child {
            display: none !important;
        }
    }
</style>

<div class="show-wrap">
    <div class="show-grid">

        {{-- LEFT --}}
        <div>
            {{-- Order header --}}
            <div class="pos-card">
                <div class="pos-card-head">
                    <div>
                        <h5 style="font-size:1.1rem">
                            <i class="bi bi-receipt me-2" style="color:var(--primary)"></i>
                            Đơn hàng #{{ $order->id }}
                        </h5>
                        <div style="font-size:.75rem;color:var(--text-3);margin-top:4px">
                            <i class="bi bi-clock me-1"></i>{{ $order->created_at->format('H:i — d/m/Y') }}
                        </div>
                    </div>

                    @if($order->status === 'pending')
                    <span class="status-badge status-pending">⏳ Chờ thanh toán</span>
                    @elseif($order->status === 'paid')
                    <span class="status-badge status-paid">✅ Đã thanh toán</span>
                    @else
                    <span class="status-badge status-cancelled">❌ Đã huỷ</span>
                    @endif
                </div>

                @if($order->status === 'cancelled')
                <div class="cancel-reason">
                    <strong>❗ Lý do hủy:</strong> {{ $order->cancelled->reason }}
                </div>
                @endif

                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th style="text-align:center">Số lượng</th>
                            <th style="text-align:right">Đơn giá</th>
                            <th style="text-align:right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:14px">
                                    @if($item->product?->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" class="item-thumb">
                                    @else
                                    <div class="item-thumb-placeholder">☕</div>
                                    @endif
                                    <div>
                                        <div class="item-name">{{ $item->product?->name ?? 'Sản phẩm đã xoá' }}</div>
                                        @if($item->product?->category)
                                        <div class="item-cat">{{ $item->product->category->name }}</div>
                                        @endif
                                        <div class="item-meta">

                                            @if($item->size)
                                            <span>📏 {{ $item->size }}</span>
                                            @endif

                                            @php
                                            $hasSugar = $item->product?->ingredients
                                            ->contains('type', 'sugar');

                                            $hasIce = $item->product?->ingredients
                                            ->contains('type', 'ice');
                                            @endphp

                                            @if($hasSugar)
                                            <span>🍬 {{ $item->sugar }}%</span>
                                            @endif

                                            @if($hasIce)
                                            <span>❄️ {{ $item->ice }}%</span>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="text-align:center">
                                <span class="qty-chip">× {{ $item->quantity }}</span>
                            </td>
                            <td style="text-align:right">
                                <span class="item-unit-price">{{ number_format($item->price, 0, ',', '.') }}₫</span>
                            </td>
                            <td style="text-align:right">
                                <span
                                    class="item-total">{{ number_format($item->price * $item->quantity, 0, ',', '.') }}₫</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="tfoot-row">
                            <td colspan="3"
                                style="text-align:right;font-weight:600;color:var(--text-2);font-size:.9rem">Tổng cộng
                            </td>
                            <td style="text-align:right">
                                <span class="grand-total">{{ number_format($order->total_price, 0, ',', '.') }}₫</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Actions --}}
            <div class="actions-row">
                <a href="{{ route('staff.orders.index') }}" class="act-btn act-back">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>

                @if($order->status === 'pending')
                <form action="{{ route('staff.orders.pay', $order->id) }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="act-btn act-pay">
                        <i class="bi bi-credit-card-fill"></i> Xác nhận thanh toán
                    </button>
                </form>
                @endif

                <a href="{{ route('staff.orders.edit', $order->id) }}"
                    class="act-btn act-edit {{ $order->status !== 'pending' ? 'act-disabled' : '' }}">
                    <i class="bi bi-pencil-square"></i> Sửa đơn
                </a>

                @if($order->status === 'pending')
                <button type="button" class="act-btn act-cancel" data-bs-toggle="modal"
                    data-bs-target="#cancelModal{{ $order->id }}">
                    <i class="bi bi-x-circle"></i> Hủy đơn
                </button>
                @endif

                <button onclick="window.print()" class="act-btn act-print">
                    <i class="bi bi-printer"></i> In đơn
                </button>
            </div>
        </div>

        {{-- RIGHT SIDEBAR --}}
        <div>
            <div class="pos-card">
                <div class="pos-card-head">
                    <h5><i class="bi bi-info-circle me-2" style="color:var(--primary)"></i>Thông tin đơn</h5>
                </div>
                <div class="pos-card-body">
                    <div class="info-row"><span>Mã đơn</span><strong>#{{ $order->id }}</strong></div>
                    <div class="info-row"><span>Bàn</span><strong>{{ $order->table?->name ?? '—' }}</strong></div>
                    <div class="info-row"><span>Nhân viên</span><strong>{{ $order->user?->name ?? '—' }}</strong></div>
                    <div class="info-row"><span>Số món</span><strong>{{ $order->items->sum('quantity') }} món</strong>
                    </div>
                    <div class="info-row"><span>Trạng thái</span>
                        @if($order->status === 'pending')
                        <span class="status-badge status-pending" style="font-size:.72rem;padding:3px 10px">⏳ Chờ
                            TT</span>
                        @elseif($order->status === 'paid')
                        <span class="status-badge status-paid" style="font-size:.72rem;padding:3px 10px">✅ Đã TT</span>
                        @else
                        <span class="status-badge status-cancelled" style="font-size:.72rem;padding:3px 10px">❌
                            Huỷ</span>
                        @endif
                    </div>
                    <div class="info-row"><span>Tạo
                            lúc</span><strong>{{ $order->created_at->format('H:i d/m/Y') }}</strong></div>
                </div>
            </div>

            {{-- Summary box --}}
            <div class="pos-card">
                <div class="pos-card-head">
                    <h5><i class="bi bi-calculator me-2" style="color:var(--primary)"></i>Tổng kết</h5>
                </div>
                <div class="pos-card-body">
                    <div
                        style="background:var(--primary-light);border-radius:var(--radius-sm);padding:16px;text-align:center">
                        <div style="font-size:.78rem;color:var(--primary);font-weight:600;margin-bottom:4px">Tổng thanh
                            toán</div>
                        <div style="font-size:1.8rem;font-weight:800;color:var(--primary)">
                            {{ number_format($order->total_price, 0, ',', '.') }}₫
                        </div>
                        <div style="font-size:.75rem;color:var(--primary);opacity:.7;margin-top:4px">
                            {{ $order->items->sum('quantity') }} món · {{ $order->items->count() }} loại
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Cancel Modal --}}
<div class="modal fade" id="cancelModal{{ $order->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
        <div class="modal-content p-4">
            <form action="{{ route('staff.orders.cancel', $order->id) }}" method="POST">
                @csrf
                <div style="text-align:center;margin-bottom:20px">
                    <div
                        style="width:56px;height:56px;background:var(--danger-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin:0 auto 12px">
                        ❌</div>
                    <h5 style="font-size:1.1rem;font-weight:700;color:var(--text-1)">Hủy đơn #{{ $order->id }}?</h5>
                    <p style="font-size:.84rem;color:var(--text-2)">Thao tác này không thể hoàn tác.</p>
                </div>
                <label
                    style="font-size:.78rem;font-weight:600;color:var(--text-2);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:8px">Lý
                    do hủy</label>
                <textarea name="reason" rows="4" placeholder="Nhập lý do hủy..." required></textarea>
                <div style="display:flex;gap:10px;margin-top:16px">
                    <button type="button" class="act-btn act-back" style="flex:1;justify-content:center"
                        data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn-confirm-cancel" style="flex:1">Xác nhận hủy</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection