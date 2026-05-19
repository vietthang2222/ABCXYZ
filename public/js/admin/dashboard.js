document.addEventListener('DOMContentLoaded', function () {
    const scriptTag = document.querySelector('script[data-revenue-labels]');
    if (!scriptTag) return;

    const labels     = JSON.parse(scriptTag.dataset.revenueLabels || '[]');
    const revenueData = JSON.parse(scriptTag.dataset.revenueData   || '[]');
    const statusData  = JSON.parse(scriptTag.dataset.statusData    || '[0,0,0]');

    /* ── Revenue Bar Chart ─────────────────────────────── */
    const revCtx = document.getElementById('revenueChart');
    if (revCtx) {
        new Chart(revCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Doanh thu',
                    data: revenueData,
                    backgroundColor: '#f59e0b',
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ' ' + Number(ctx.raw).toLocaleString('vi-VN') + 'đ'
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        grid: { color: '#f3f4f6' },
                        ticks: {
                            callback: val => {
                                if (val >= 1000000) return (val/1000000).toFixed(1) + 'M';
                                if (val >= 1000)    return (val/1000).toFixed(0) + 'K';
                                return val;
                            }
                        }
                    }
                }
            }
        });
    }

    /* ── Status Donut Chart ────────────────────────────── */
    const statCtx = document.getElementById('statusChart');
    if (statCtx) {
        new Chart(statCtx, {
            type: 'doughnut',
            data: {
                labels: ['Chờ thanh toán', 'Đã thanh toán', 'Đã hủy'],
                datasets: [{
                    data: statusData,
                    backgroundColor: ['#f59e0b', '#22c55e', '#ef4444'],
                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverOffset: 4,
                }]
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ' ' + ctx.label + ': ' + ctx.raw
                        }
                    }
                }
            }
        });
    }
});