@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .trend-up { color: #10b981; font-size: 12px; }
    .trend-down { color: #ef4444; font-size: 12px; }
    .chart-card { height: 320px; }
    
    @media (max-width: 768px) {
        .stat-card { padding: 16px; gap: 12px; }
        .stat-icon { width: 40px; height: 40px; font-size: 18px; border-radius: 10px; }
        .stat-value { font-size: 22px; }
        .stat-label { font-size: 12px; }
        .chart-card { height: 260px; }
    }

</style>
@endpush

@section('content')

<!-- Branch Switcher (Admin) -->
@if(auth()->user()->isAdmin() && $branches->count() > 0)
<div class="card mb-6" style="border-left: 4px solid var(--primary);">
    <div class="card-body" style="padding: 14px 20px;">
        <form action="{{ route('dashboard.switchBranch') }}" method="POST" class="flex items-center gap-3" style="flex-wrap: wrap;">
            @csrf
            <span class="fw-600" style="font-size: 13px;"><i class="bi bi-building"></i> Viewing Branch:</span>
            <select name="branch_id" class="form-select" style="width: auto; min-width: 200px; padding: 7px 12px;">
                <option value="">All Branches</option>
                @foreach($branches as $branch)
                <option value="{{ $branch->id }}" {{ session('active_branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-secondary btn-sm">Switch</button>
        </form>
    </div>
</div>
@endif

<!-- Stats Grid -->
<div class="grid grid-4 mb-6">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(99,102,241,0.1);">
            <i class="bi bi-cart-check-fill" style="color: var(--primary);"></i>
        </div>
        <div>
            <div class="stat-value" style="color: var(--primary);">{{ number_format($todaySales) }}</div>
            <div class="stat-label">Today's Sales</div>
            <div class="trend-up"><i class="bi bi-arrow-up"></i> Live count</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(14,165,233,0.1);">
            <i class="bi bi-cash-coin" style="color: var(--secondary);"></i>
        </div>
        <div>
            <div class="stat-value" style="color: var(--secondary);">{{ currency() }}{{ number_format($todayRevenue, 2) }}</div>
            <div class="stat-label">Today's Revenue</div>
            <div class="text-muted" style="font-size: 12px;">Month: {{ currency() }}{{ number_format($monthRevenue, 2) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16,185,129,0.1);">
            <i class="bi bi-graph-up-arrow" style="color: var(--success);"></i>
        </div>
        <div>
            <div class="stat-value" style="color: var(--success);">{{ currency() }}{{ number_format($todayProfit, 2) }}</div>
            <div class="stat-label">Today's Profit</div>
            <div class="text-muted" style="font-size: 12px;">Month: {{ currency() }}{{ number_format($monthProfit, 2) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239,68,68,0.1);">
            <i class="bi bi-exclamation-triangle-fill" style="color: var(--danger);"></i>
        </div>
        <div>
            <div class="stat-value" style="color: var(--danger);">{{ $lowStockProducts->count() }}</div>
            <div class="stat-label">Low Stock Items</div>
            <div class="trend-down">{{ $lowStockProducts->count() > 0 ? 'Needs attention' : 'All good!' }}</div>
        </div>
    </div>
</div>

<!-- Charts + Activity Row -->
<div class="grid grid-2 mb-6">
    <!-- Revenue Chart -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-bar-chart-fill" style="color: var(--primary);"></i> Revenue — Last 7 Days</span>
            <a href="{{ route('reports.daily') }}" class="btn-secondary btn-sm">View Report</a>
        </div>
        <div class="card-body">
            <canvas id="revenueChart" style="max-height: 250px;"></canvas>
        </div>
    </div>

    <!-- Top Products -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-trophy-fill" style="color: var(--warning);"></i> Top Products This Month</span>
        </div>
        <div class="card-body" style="padding: 0;">
            @forelse($topProducts as $i => $product)
            <div class="flex items-center gap-3" style="padding: 12px 20px; border-bottom: 1px solid var(--border-color);">
                <div style="width: 28px; height: 28px; border-radius: 50%; background: {{ ['rgba(99,102,241,0.15)', 'rgba(14,165,233,0.15)', 'rgba(16,185,129,0.15)', 'rgba(245,158,11,0.15)', 'rgba(239,68,68,0.15)'][$i % 5] }}; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: {{ ['#6366f1', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444'][$i % 5] }};">{{ $i + 1 }}</div>
                <div style="flex: 1; min-width: 0;">
                    <div class="fw-600" style="font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $product->name }}</div>
                    <div style="font-size: 11px; color: var(--text-secondary);">{{ number_format($product->total_qty) }} units sold</div>
                </div>
                <div class="fw-700" style="color: var(--success); font-size: 14px; white-space: nowrap;">{{ currency() }}{{ number_format($product->total_revenue, 0) }}</div>
            </div>

            @empty
            <div style="padding: 40px; text-align: center; color: var(--text-secondary);">
                <i class="bi bi-bar-chart" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                No sales data yet
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Low Stock Alert -->
@if($lowStockProducts->count() > 0)
<div class="card mb-6">
    <div class="card-header">
        <span class="card-title"><i class="bi bi-exclamation-triangle-fill" style="color: var(--warning);"></i> Low Stock Alerts</span>
        <a href="{{ route('products.index', ['stock_filter' => 'low']) }}" class="btn-danger btn-sm">View All</a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Current Stock</th>
                    <th>Min. Threshold</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStockProducts->take(5) as $product)
                <tr>
                    <td class="fw-600">{{ $product->name }}</td>
                    <td><span class="badge badge-info">{{ $product->category->name }}</span></td>
                    <td>
                        <span class="{{ $product->stock_quantity == 0 ? 'text-danger fw-700' : 'text-warning fw-600' }}">
                            {{ $product->stock_quantity }}
                        </span>
                    </td>
                    <td>{{ $product->low_stock_threshold }}</td>
                    <td>
                        <span class="badge {{ $product->stock_quantity == 0 ? 'badge-danger' : 'badge-warning' }}">
                            {{ $product->stock_quantity == 0 ? 'Out of Stock' : 'Low Stock' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('products.show', $product) }}" class="btn-secondary btn-sm">Restock</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
const labels = @json($dailyRevenue->pluck('date')->map(fn($d) => date('D, M j', strtotime($d))));
const data   = @json($dailyRevenue->pluck('total'));

new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Revenue ($)',
            data,
            backgroundColor: 'rgba(99,102,241,0.15)',
            borderColor: '#6366f1',
            borderWidth: 2,
            borderRadius: 8,
            hoverBackgroundColor: 'rgba(99,102,241,0.3)',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' $' + Number(ctx.raw).toFixed(2)
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.04)' },
                ticks: { callback: v => '{{ currency() }}' + v }
            },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
