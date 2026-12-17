@extends('layouts.admin.master')

@section('title', 'Dashboard')

@section('content')
    <section class="stat-grid">
        <article class="stat-card">
            <div class="stat-card__icon teal"><i class="fa-solid fa-bag-shopping"></i></div>
            <div class="stat-card__label">Orders</div>
            <div class="stat-card__value"><span data-counter="{{ $stats['orders'] }}">0</span></div>
            <div class="stat-card__trend up">{{ $stats['orders_pending'] }} pending</div>
        </article>

        <article class="stat-card">
            <div class="stat-card__icon blue"><i class="fa-solid fa-box"></i></div>
            <div class="stat-card__label">Products</div>
            <div class="stat-card__value"><span data-counter="{{ $stats['products'] }}">0</span></div>
            <div class="stat-card__trend up">{{ $stats['products_total'] }} total in catalog</div>
        </article>

        <article class="stat-card">
            <div class="stat-card__icon amber"><i class="fa-solid fa-users"></i></div>
            <div class="stat-card__label">Users</div>
            <div class="stat-card__value"><span data-counter="{{ $stats['users'] }}">0</span></div>
            <div class="stat-card__trend up">Registered accounts</div>
        </article>

        <article class="stat-card">
            <div class="stat-card__icon green"><i class="fa-solid fa-dollar-sign"></i></div>
            <div class="stat-card__label">Earning</div>
            <div class="stat-card__value">${{ number_format($stats['revenue'], 2) }}</div>
            <div class="stat-card__trend up">${{ number_format($stats['revenue_month'], 2) }} this month</div>
        </article>
    </section>

    <section class="dash-grid">
        <article class="aqua-panel">
            <div class="aqua-panel__head">
                <h3>Orders (last 7 days)</h3>
            </div>
            <div class="aqua-panel__body">
                <div class="dash-chart">
                    <canvas id="ordersChart" height="120" aria-label="Orders chart"></canvas>
                </div>
            </div>
        </article>

        <article class="aqua-panel">
            <div class="aqua-panel__head">
                <h3>Order status</h3>
            </div>
            <div class="aqua-panel__body">
                <div class="dash-chart dash-chart--donut">
                    <canvas id="orderStatusChart" height="120" aria-label="Order status chart"></canvas>
                </div>
                @if (empty($charts['order_status']['values']))
                    <p class="dash-chart__empty">No orders yet.</p>
                @endif
            </div>
        </article>
    </section>

    <section class="dash-grid">
        <article class="aqua-panel">
            <div class="aqua-panel__head">
                <h3>Revenue (last 7 days)</h3>
            </div>
            <div class="aqua-panel__body">
                <div class="dash-chart">
                    <canvas id="revenueChart" height="120" aria-label="Revenue chart"></canvas>
                </div>
            </div>
        </article>

        <article class="aqua-panel">
            <div class="aqua-panel__head">
                <h3>Recent orders</h3>
                <a href="{{ route('admin.orders.orders.index') }}" class="dash-panel-link">View all</a>
            </div>
            <div class="aqua-panel__body aqua-panel__body--flush">
                <div class="aqua-table-wrap">
                    <table class="aqua-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.orders.show', $order) }}" class="crm-title-link">
                                            <strong>{{ $order->order_number }}</strong>
                                        </a>
                                    </td>
                                    <td>{{ $order->name ?: ($order->email ?: '—') }}</td>
                                    <td>${{ number_format((float) $order->subtotal, 2) }}</td>
                                    <td>
                                        <span class="btn-soft info">{{ ucfirst($order->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">No orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </article>
    </section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(function () {
    var chartData = @json($charts);
    var textColor = '#94a3b8';
    var gridColor = 'rgba(148, 163, 184, 0.12)';
    var font = { family: 'inherit', size: 11 };

    function baseScales() {
        return {
            x: {
                ticks: { color: textColor, font: font },
                grid: { color: gridColor, drawBorder: false }
            },
            y: {
                beginAtZero: true,
                ticks: { color: textColor, font: font, precision: 0 },
                grid: { color: gridColor, drawBorder: false }
            }
        };
    }

    var ordersEl = document.getElementById('ordersChart');
    if (ordersEl && window.Chart) {
        new Chart(ordersEl, {
            type: 'bar',
            data: {
                labels: chartData.orders.labels,
                datasets: [{
                    label: 'Orders',
                    data: chartData.orders.values,
                    backgroundColor: 'rgba(99, 102, 241, 0.65)',
                    borderColor: '#818cf8',
                    borderWidth: 1,
                    borderRadius: 6,
                    maxBarThickness: 28
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: baseScales()
            }
        });
    }

    var revenueEl = document.getElementById('revenueChart');
    if (revenueEl && window.Chart) {
        new Chart(revenueEl, {
            type: 'line',
            data: {
                labels: chartData.revenue.labels,
                datasets: [{
                    label: 'Revenue',
                    data: chartData.revenue.values,
                    borderColor: '#4ade80',
                    backgroundColor: 'rgba(74, 222, 128, 0.15)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointBackgroundColor: '#4ade80'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: baseScales().x,
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: textColor,
                            font: font,
                            callback: function (value) { return '$' + value; }
                        },
                        grid: { color: gridColor, drawBorder: false }
                    }
                }
            }
        });
    }

    var statusEl = document.getElementById('orderStatusChart');
    if (statusEl && window.Chart && chartData.order_status.values.length) {
        new Chart(statusEl, {
            type: 'doughnut',
            data: {
                labels: chartData.order_status.labels,
                datasets: [{
                    data: chartData.order_status.values,
                    backgroundColor: [
                        '#6366f1',
                        '#3b82f6',
                        '#22c55e',
                        '#4ade80',
                        '#ef4444',
                        '#f59e0b'
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: textColor,
                            font: font,
                            boxWidth: 10,
                            padding: 12
                        }
                    }
                }
            }
        });
    }
})();
</script>
@endpush
