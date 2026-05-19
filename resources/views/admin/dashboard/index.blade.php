@extends('layouts.master')

@section('title', 'Dashboard')

@section('breadcrumb')
<li class="breadcrumb-item">Home</li>
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

<style>
    /* ================================================
   STAT CARDS LỚN
================================================ */
    .stat-card {
        border-radius: 14px;
        padding: 20px 22px 16px;
        color: #fff;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 120px;
        position: relative;
        overflow: hidden;
    }

    .stat-card-bg-brown {
        background: linear-gradient(135deg, #3b1f0d, #7a4a28);
    }

    .stat-card-bg-orange {
        background: linear-gradient(135deg, #92400e, #c97b14);
    }

    .stat-card-bg-green {
        background: linear-gradient(135deg, #14532d, #1a9c48);
    }

    .stat-card-bg-blue {
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
    }

    .stat-card-inner {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .stat-card-text h6 {
        font-size: 13px;
        font-weight: 500;
        opacity: .88;
        margin: 0 0 6px;
    }

    .stat-card-text h2 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        line-height: 1.1;
    }

    .stat-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(255, 255, 255, .20);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .stat-card-sub {
        font-size: 12px;
        opacity: .82;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 10px;
    }

    /* ================================================
   MINI CARDS NHO
================================================ */
    .mini-card {
        background: #fff;
        border-radius: 14px;
        padding: 16px 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
        height: 100%;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .mini-card-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .mini-icon-brown {
        background: #fef3e2;
        color: #92400e;
    }

    .mini-icon-purple {
        background: #f0eeff;
        color: #6d28d9;
    }

    .mini-icon-green {
        background: #ecfdf5;
        color: #15803d;
    }

    .mini-icon-indigo {
        background: #eef2ff;
        color: #4338ca;
    }

    .mini-card-label {
        font-size: 13px;
        color: #6b7280;
        margin: 0 0 3px;
    }

    .mini-card-value {
        font-size: 26px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
        line-height: 1;
    }

    /* ================================================
   CARD WRAPPER
================================================ */
    .db-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
        height: 100%;
    }

    .db-card-header {
        padding: 18px 20px 0;
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .db-card-body {
        padding: 16px 20px 20px;
    }

    /* ================================================
   STATUS LEGEND
================================================ */
    .legend-dot {
        width: 14px;
        height: 14px;
        border-radius: 3px;
        display: inline-block;
        flex-shrink: 0;
    }

    .donut-center-label {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        pointer-events: none;
    }

    .donut-wrap {
        position: relative;
        width: 180px;
        height: 180px;
        flex-shrink: 0;
    }

    /* ================================================
   TOP PRODUCTS
================================================ */
    .rank-badge {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        color: #fff;
        flex-shrink: 0;
    }

    .rank-1 {
        background: #f59e0b;
    }

    .rank-2 {
        background: #9ca3af;
    }

    .rank-3 {
        background: #b45309;
    }

    .rank-4,
    .rank-5 {
        background: #d1d5db;
        color: #374151;
    }

    /* ================================================
   TABLE BOX SO DO BAN
================================================ */
    .tbl-box {
        width: 72px;
        height: 54px;
        border-radius: 10px;
        border: 2px solid #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 13px;
    }

    .tbl-empty {
        background: #ecfdf5;
        border-color: #22c55e;
        color: #15803d;
    }

    .tbl-using {
        background: #fef3c7;
        border-color: #f59e0b;
        color: #92400e;
    }

    .tbl-reserved {
        background: #eff6ff;
        border-color: #3b82f6;
        color: #1e40af;
    }

    /* ================================================
   QUICK ACTION
================================================ */
    .qa-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 14px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: .18s;
        cursor: pointer;
        border: none;
        width: 100%;
        text-align: left;
    }

    .qa-btn-primary {
        background: #3b1f0d;
        color: #fff !important;
    }

    .qa-btn-primary:hover {
        background: #2a1509;
        color: #fff !important;
    }

    .qa-btn-outline {
        background: #fff;
        color: #374151 !important;
        border: 1.5px solid #e5e7eb;
    }

    .qa-btn-outline:hover {
        background: #f9fafb;
    }

    .qa-btn-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .qa-btn-primary .qa-btn-icon {
        background: rgba(255, 255, 255, .18);
    }

    .qa-btn-outline .qa-btn-icon {
        background: #f3f4f6;
        color: #6b7280;
    }

    /* ================================================
   ACTIVITY
================================================ */
    .act-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 0;
        border-bottom: 1px solid #f3f4f6;
        font-size: 13px;
        color: #374151;
    }

    .act-item:last-child {
        border-bottom: none;
    }

    .act-icon {
        font-size: 14px;
        width: 22px;
        text-align: center;
        flex-shrink: 0;
    }

    /* ================================================
   ORDERS TABLE
================================================ */
    .orders-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .orders-table thead th {
        background: #fef9f0;
        color: #b45309;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
        padding: 10px 14px;
        border-bottom: 1px solid #f3e8d0;
    }

    .orders-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #f9f5ef;
        color: #374151;
    }

    .orders-table tbody tr:last-child td {
        border-bottom: none;
    }

    .order-id-link {
        color: #b45309;
        font-weight: 600;
        text-decoration: none;
    }

    .order-id-link:hover {
        text-decoration: underline;
    }

    /* ================================================
   BADGE
================================================ */
    .badge-status {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-paid {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    /* ================================================
   PROGRESS
================================================ */
    .prog {
        height: 7px;
        border-radius: 20px;
        background: #f3f4f6;
        overflow: hidden;
    }

    .prog-bar {
        height: 100%;
        border-radius: 20px;
    }

    .view-all-link {
        color: #b45309;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* Các col trong cùng hàng stretch chiều cao bằng nhau */
    .row.g-4>[class*="col-lg-5"],
    .row.g-4>[class*="col-lg-4"],
    .row.g-4>[class*="col-lg-3"],
    .row.g-4>[class*="col-lg-9"] {
        display: flex;
        flex-direction: column;
    }

    .row.g-4>[class*="col-lg-5"]>.db-card,
    .row.g-4>[class*="col-lg-4"]>.db-card,
    .row.g-4>[class*="col-lg-3"]>.db-card,
    .row.g-4>[class*="col-lg-9"]>.db-card {
        flex: 1;
    }
</style>

<div class="row g-4">

    {{-- ===== STAT CARDS LON ===== --}}
    <div class="col-md-3">
        <div class="stat-card stat-card-bg-brown">
            <div class="stat-card-inner">
                <div class="stat-card-icon">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div class="stat-card-text">
                    <h6>Doanh thu hôm nay</h6>
                    <h2>{{ number_format($todayRevenue) }}đ</h2>
                </div>

            </div>
            <div class="stat-card-sub">
                <i class="bi bi-arrow-up-short"></i> Tổng doanh thu đã thanh toán
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card stat-card-bg-orange">
            <div class="stat-card-inner">
                <div class="stat-card-icon">
                    <i class="bi bi-receipt"></i>
                </div>
                <div class="stat-card-text">
                    <h6>Đơn hàng hôm nay</h6>
                    <h2>{{ $todayOrders }}</h2>
                </div>
            </div>
            <div class="stat-card-sub">
                <i class="bi bi-clock"></i> Số đơn phát sinh hôm nay
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card stat-card-bg-green">
            <div class="stat-card-inner">
                <div class="stat-card-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div class="stat-card-text">
                    <h6>Doanh thu tháng</h6>
                    <h2>{{ number_format($monthRevenue) }}đ</h2>
                </div>

            </div>
            <div class="stat-card-sub">
                <i class="bi bi-arrow-up-short"></i> Tổng doanh thu tháng này
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card stat-card-bg-blue">
            <div class="stat-card-inner">
                <div class="stat-card-icon">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                </div>
                <div class="stat-card-text">
                    <h6>Bàn đang phục vụ</h6>
                    <h2>{{ $servingTables }}/{{ $totalTables }}</h2>
                </div>
            </div>
            <div class="stat-card-sub">
                <i class="bi bi-info-circle"></i> {{ $totalTables - $servingTables }} bàn còn trống
            </div>
        </div>
    </div>

    {{-- ===== MINI CARDS NHO ===== --}}
    <div class="col-md-3">
        <div class="mini-card">
            <div class="mini-card-icon mini-icon-brown"><i class="bi bi-cup-hot-fill"></i></div>
            <div>
                <p class="mini-card-label">Sản phẩm</p>
                <p class="mini-card-value">{{ $totalProducts }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="mini-card">
            <div class="mini-card-icon mini-icon-purple"><i class="bi bi-people-fill"></i></div>
            <div>
                <p class="mini-card-label">Nhân viên</p>
                <p class="mini-card-value">{{ $totalUsers }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="mini-card">
            <div class="mini-card-icon mini-icon-green"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <p class="mini-card-label">Đã thanh toán</p>
                <p class="mini-card-value">{{ $paidOrders }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="mini-card">
            <div class="mini-card-icon mini-icon-indigo"><i class="bi bi-bookmark-fill"></i></div>
            <div>
                <p class="mini-card-label">Danh mục</p>
                <p class="mini-card-value">{{ $totalCategories }}</p>
            </div>
        </div>
    </div>

    {{-- ===== CHART (col-7) + TRANG THAI DON (col-5) ===== --}}
    <div class="col-lg-7">
        <div class="db-card">
            <div class="db-card-header">Doanh thu 7 ngày qua</div>
            <div class="db-card-body">
                <canvas id="revenueChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="db-card">
            <div class="db-card-header">Trạng thái đơn hàng</div>
            <div class="db-card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="donut-wrap">
                        <canvas id="statusChart" width="180" height="180"></canvas>
                        <div class="donut-center-label">
                            <div style="font-size:22px;font-weight:700;color:#1f2937;line-height:1.1;">
                                {{ $totalOrderStatus }}
                            </div>
                            <div style="font-size:12px;color:#6b7280;">đơn</div>
                        </div>
                    </div>
                    <div style="flex:1;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="legend-dot" style="background:#f59e0b;"></span>
                            <span style="font-size:13px;flex:1;">Chờ thanh toán</span>
                            <strong style="font-size:13px;white-space:nowrap;">
                                {{ $pendingCount }}
                                ({{ $totalOrderStatus > 0 ? round(($pendingCount/$totalOrderStatus)*100) : 0 }}%)
                            </strong>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="legend-dot" style="background:#22c55e;"></span>
                            <span style="font-size:13px;flex:1;">Đã thanh toán</span>
                            <strong style="font-size:13px;white-space:nowrap;">
                                {{ $paidCount }}
                                ({{ $totalOrderStatus > 0 ? round(($paidCount/$totalOrderStatus)*100) : 0 }}%)
                            </strong>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="legend-dot" style="background:#ef4444;"></span>
                            <span style="font-size:13px;flex:1;">Đã hủy</span>
                            <strong style="font-size:13px;white-space:nowrap;">
                                {{ $cancelledCount }}
                                ({{ $totalOrderStatus > 0 ? round(($cancelledCount/$totalOrderStatus)*100) : 0 }}%)
                            </strong>
                        </div>
                    </div>
                </div>
                <div style="font-size:13px;color:#6b7280;margin-bottom:6px;">
                    Thành công: <strong
                        style="color:#15803d;">{{ $totalOrderStatus > 0 ? round(($paidCount/$totalOrderStatus)*100) : 0 }}%
                        thành công</strong>
                </div>
                <div class="prog">
                    <div class="prog-bar bg-success"
                        style="width:{{ $totalOrderStatus > 0 ? round(($paidCount/$totalOrderStatus)*100) : 0 }}%;">
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-1" style="font-size:11px;color:#9ca3af;">
                    <span>0%</span><span>100%</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== HANG 3: TOP SP (col-5) + SO DO BAN (col-4) + THAO TAC NHANH (col-3) ===== --}}
    {{-- Dùng align-items-stretch để các card cùng chiều cao --}}
    <div class="col-lg-5" style="display:flex; flex-direction:column;">
        <div class="db-card" style="flex:1;">
            <div class="db-card-header">Top sản phẩm bán chạy</div>
            <div class="db-card-body">
                @foreach($topProducts as $index => $item)
                <div class="{{ $index < (count($topProducts)-1) ? 'mb-4' : '' }}">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="rank-badge rank-{{ $index+1 }}">{{ $index+1 }}</span>
                        <span
                            style="font-size:14px;font-weight:600;flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $item->name }}</span>
                        <span
                            style="font-size:13px;color:#6b7280;white-space:nowrap;margin-right:6px;">{{ $item->total_sold }}
                            ly</span>
                        @if(isset($item->price) && $item->price > 0)
                        <span
                            style="font-size:13px;font-weight:700;color:#374151;white-space:nowrap;">{{ number_format($item->price * $item->total_sold / 1000) }}Kđ</span>
                        @endif
                    </div>
                    <div class="prog">
                        <div class="prog-bar" style="width:{{ min((int)$item->total_sold,100) }}%;background:#f59e0b;">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-4" style="display:flex; flex-direction:column;">
        <div class="db-card" style="flex:1;">
            <div class="db-card-header">Sơ đồ bàn</div>
            <div class="db-card-body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach($tables as $table)
                    <div
                        class="tbl-box {{ $table->status == 'using' ? 'tbl-using' : ($table->status == 'reserved' ? 'tbl-reserved' : 'tbl-empty') }}">
                        {{ $table->name }}
                    </div>
                    @endforeach
                </div>
                <div class="d-flex align-items-center gap-4 mt-2" style="font-size:13px;">
                    <span class="d-flex align-items-center gap-1">
                        <span
                            style="width:12px;height:12px;border-radius:3px;background:#22c55e;display:inline-block;"></span>
                        Trống: <strong>{{ $emptyTables }}</strong>
                    </span>
                    <span class="d-flex align-items-center gap-1">
                        <span
                            style="width:12px;height:12px;border-radius:3px;background:#f59e0b;display:inline-block;"></span>
                        Bận: <strong>{{ $usingTables }}</strong>
                    </span>
                    <span class="d-flex align-items-center gap-1">
                        <span
                            style="width:12px;height:12px;border-radius:3px;background:#3b82f6;display:inline-block;"></span>
                        Tổng: <strong>{{ $totalTables }}</strong>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3" style="display:flex; flex-direction:column;">
        <div class="db-card" style="flex:1;">
            <div class="db-card-header">Thao tác nhanh</div>
            <div class="db-card-body d-grid gap-2">
                <a href="{{ route('admin.orders.index') }}" class="qa-btn qa-btn-primary">
                    <span class="qa-btn-icon"><i class="bi bi-plus-circle-fill"></i></span>
                    Tạo đơn hàng mới
                </a>
                <a href="{{ route('admin.products.index') }}" class="qa-btn qa-btn-outline">
                    <span class="qa-btn-icon"><i class="bi bi-cup-hot"></i></span>
                    Thêm sản phẩm
                </a>
                <a href="{{ route('admin.categories.index') }}" class="qa-btn qa-btn-outline">
                    <span class="qa-btn-icon"><i class="bi bi-bookmark"></i></span>
                    Thêm danh mục
                </a>
                <a href="{{ route('admin.tables.index') }}" class="qa-btn qa-btn-outline">
                    <span class="qa-btn-icon"><i class="bi bi-grid"></i></span>
                    Thêm bàn mới
                </a>
            </div>
        </div>
    </div>

    {{-- ===== HANG 4: DON HANG GAN DAY (col-9) + HOAT DONG GAN DAY (col-3) ===== --}}
    <div class="col-lg-9">
        <div class="db-card">
            <div class="db-card-header">Đơn hàng gần đây</div>
            <div class="db-card-body" style="padding:0;">
                <div style="overflow-x:auto;">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>#Đơn</th>
                                <th>Bàn</th>
                                <th>Nhân viên</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th style="text-align:center;">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td><a href="#" class="order-id-link">#{{ $order->id }}</a></td>
                                <td>{{ optional($order->table)->name ?? '--' }}</td>
                                <td>{{ optional($order->user)->name ?? '--' }}</td>
                                <td>{{ number_format($order->total_price) }}đ</td>
                                <td>
                                    @if($order->status == 'paid')
                                    <span class="badge-status badge-paid">Đã TT</span>
                                    @elseif($order->status == 'pending')
                                    <span class="badge-status badge-pending">Chờ TT</span>
                                    @else
                                    <span class="badge-status badge-cancelled">Đã hủy</span>
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                    <a href="{{ route('admin.orders.index') }}" style="color:#9ca3af;font-size:17px;">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-center py-3">
                    <a href="{{ route('admin.orders.index') }}" class="view-all-link">
                        Xem tất cả <i class="bi bi-arrow-right-circle"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="db-card h-100">
            <div class="db-card-header">Hoạt động gần đây</div>
            <div class="db-card-body" style="padding-top:8px;padding-bottom:8px;">
                @foreach($recentOrders->take(3) as $order)
                <div class="act-item">
                    @if($order->status == 'paid')
                    <span class="act-icon" style="color:#15803d;"><i class="bi bi-check-lg"></i></span>
                    <span>Đơn #{{ $order->id }} đã thanh toán</span>
                    @elseif($order->status == 'pending')
                    <span class="act-icon" style="color:#92400e;"><i class="bi bi-plus-lg"></i></span>
                    <span>Đơn mới #{{ $order->id }} tại {{ optional($order->table)->name ?? '--' }}</span>
                    @else
                    <span class="act-icon" style="color:#dc2626;"><i class="bi bi-x-lg"></i></span>
                    <span>Đơn #{{ $order->id }} đã bị hủy</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/admin/dashboard.js') }}" data-revenue-labels='@json($revenueLabels)'
    data-revenue-data='@json($revenueData)' data-status-data='@json([$pendingCount, $paidCount, $cancelledCount])'>
</script>
@endpush