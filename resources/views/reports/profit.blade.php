@extends('layouts.app')
@section('title', 'Profit & Loss Report')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Profit & Loss Report</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">{{ Carbon\Carbon::parse($startDate)->format('M d, Y') }} — {{ Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
    </div>
    <a href="{{ route('reports.daily') }}" class="btn-secondary"><i class="bi bi-arrow-left"></i> Daily Report</a>
</div>

<!-- Date Range Filter -->
<div class="card mb-6">
    <div class="card-body" style="padding: 14px 20px;">
        <form method="GET" class="flex gap-3 items-center">
            <label class="fw-600" style="font-size: 13px;">Date Range:</label>
            <input type="date" name="start_date" class="form-control" style="width: auto;" value="{{ $startDate }}">
            <span class="text-muted">to</span>
            <input type="date" name="end_date" class="form-control" style="width: auto;" value="{{ $endDate }}">
            <button type="submit" class="btn-primary btn-sm">Generate Report</button>
        </form>
    </div>
</div>

<div class="grid grid-3 gap-4 mb-6">
    <div class="stat-card" style="border-top: 4px solid var(--secondary);">
        <div class="stat-icon" style="background: rgba(14,165,233,0.1);"><i class="bi bi-graph-up-arrow" style="color: var(--secondary);"></i></div>
        <div>
            <div class="stat-value" style="color: var(--secondary);">{{ currency() }}{{ number_format($totalRevenue, 2) }}</div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
    <div class="stat-card" style="border-top: 4px solid var(--danger);">
        <div class="stat-icon" style="background: rgba(239,68,68,0.1);"><i class="bi bi-graph-down-arrow" style="color: var(--danger);"></i></div>
        <div>
            <div class="stat-value" style="color: var(--danger);">{{ currency() }}{{ number_format($totalCost, 2) }}</div>
            <div class="stat-label">Total COGS (Cost of Goods)</div>
        </div>
    </div>
    <div class="stat-card" style="border-top: 4px solid var(--success);">
        <div class="stat-icon" style="background: rgba(16,185,129,0.1);"><i class="bi bi-piggy-bank" style="color: var(--success);"></i></div>
        <div>
            <div class="stat-value" style="color: var(--success);">{{ currency() }}{{ number_format($grossProfit, 2) }}</div>
            <div class="stat-label">Gross Profit ({{ $totalRevenue > 0 ? number_format(($grossProfit / $totalRevenue) * 100, 1) : 0 }}%)</div>
        </div>
    </div>
</div>

<div class="card mb-6">
    <div class="card-header"><span class="card-title"><i class="bi bi-bar-chart-fill" style="color: var(--primary);"></i> Daily Profit Trend</span></div>
    <div class="card-body">
        <canvas id="profitChart" style="height: 300px; width: 100%;"></canvas>
    </div>
</div>

@push('scripts')
<script>
const labels = @json($dailyProfit->pluck('date')->map(fn($d) => Carbon\Carbon::parse($d)->format('M d')));
const revData = @json($dailyProfit->pluck('revenue'));
const profitData = @json($dailyProfit->pluck('profit'));

new Chart(document.getElementById('profitChart'), {
    type: 'line',
    data: {
        labels,
        datasets: [
            {
                label: 'Revenue',
                data: revData,
                borderColor: '#0ea5e9',
                backgroundColor: 'rgba(14,165,233,0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Gross Profit',
                data: profitData,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,0.1)',
                tension: 0.4,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            tooltip: { callbacks: { label: ctx => ctx.dataset.label + ': $' + Number(ctx.raw).toFixed(2) } }
        },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => '{{ currency() }}' + v } }
        }
    }
});
</script>
@endpush
@endsection
