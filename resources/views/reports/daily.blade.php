@extends('layouts.app')
@section('title', 'Reports')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Daily Sales Report</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">{{ \Carbon\Carbon::parse($date)->format('l, F d Y') }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('reports.profit') }}" class="btn-secondary"><i class="bi bi-graph-up-arrow"></i> Profit Report</a>
        <a href="{{ route('reports.daily.pdf', ['date' => $date]) }}" class="btn-primary"><i class="bi bi-file-pdf"></i> Export PDF</a>
    </div>
</div>

<!-- Date Picker -->
<div class="card mb-6">
    <div class="card-body" style="padding: 14px 20px;">
        <form method="GET" class="flex gap-3 items-center">
            <label class="fw-600" style="font-size: 13px;">Select Date:</label>
            <input type="date" name="date" class="form-control" style="width: auto;" value="{{ $date }}" max="{{ now()->toDateString() }}">
            <button type="submit" class="btn-primary btn-sm">View</button>
        </form>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-4 mb-6">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(99,102,241,0.1);"><i class="bi bi-receipt" style="color: var(--primary);"></i></div>
        <div><div class="stat-value" style="color: var(--primary);">{{ $totalTransactions }}</div><div class="stat-label">Transactions</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(14,165,233,0.1);"><i class="bi bi-cash-coin" style="color: var(--secondary);"></i></div>
        <div><div class="stat-value" style="color: var(--secondary); font-size: 20px;">{{ currency() }}{{ number_format($totalRevenue, 2) }}</div><div class="stat-label">Revenue</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16,185,129,0.1);"><i class="bi bi-graph-up" style="color: var(--success);"></i></div>
        <div><div class="stat-value" style="color: var(--success); font-size: 20px;">{{ currency() }}{{ number_format($totalProfit, 2) }}</div><div class="stat-label">Gross Profit</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245,158,11,0.1);"><i class="bi bi-percent" style="color: var(--warning);"></i></div>
        <div><div class="stat-value" style="color: var(--warning); font-size: 20px;">{{ $totalRevenue > 0 ? number_format(($totalProfit / $totalRevenue) * 100, 1) : 0 }}%</div><div class="stat-label">Profit Margin</div></div>
    </div>
</div>

<div class="grid grid-2 gap-4 mb-6">
    <!-- Payment Breakdown -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="bi bi-pie-chart-fill" style="color: var(--primary);"></i> Payment Methods</span></div>
        <div class="card-body">
            @forelse($paymentBreakdown as $pb)
            <div class="flex justify-between items-center" style="padding: 8px 0; border-bottom: 1px solid var(--border-color);">
                <div class="flex items-center gap-2">
                    <i class="bi {{ $pb->payment_method === 'cash' ? 'bi-cash-coin' : ($pb->payment_method === 'card' ? 'bi-credit-card' : 'bi-wallet2') }}" style="color: var(--primary);"></i>
                    <span class="fw-600">{{ ucfirst($pb->payment_method) }}</span>
                    <span class="badge badge-primary">{{ $pb->count }}x</span>
                </div>
                <span class="fw-700">{{ currency() }}{{ number_format($pb->total, 2) }}</span>
            </div>
            @empty
            <p class="text-muted" style="text-align: center; padding: 20px;">No transactions</p>
            @endforelse
        </div>
    </div>

    <!-- Top Products -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="bi bi-trophy-fill" style="color: var(--warning);"></i> Top Products Today</span></div>
        <div class="card-body" style="padding: 0;">
            @forelse($topProducts as $i => $p)
            <div class="flex items-center gap-3" style="padding: 10px 16px; border-bottom: 1px solid var(--border-color);">
                <span style="font-size: 12px; font-weight: 700; color: #94a3b8;">#{{ $i+1 }}</span>
                <div style="flex:1;"><div class="fw-600" style="font-size:13px;">{{ $p->name }}</div></div>
                <span class="badge badge-success">{{ $p->qty }} sold</span>
                <span class="fw-700">{{ currency() }}{{ number_format($p->revenue, 2) }}</span>
            </div>
            @empty
            <p class="text-muted" style="text-align: center; padding: 40px;">No sales data</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Transactions List -->
<div class="card">
    <div class="card-header">
        <span class="card-title">All Transactions ({{ $sales->count() }})</span>
        <span>Discount: {{ currency() }}{{ number_format($totalDiscount, 2) }} | Tax: {{ currency() }}{{ number_format($totalTax, 2) }}</span>
    </div>
    <div class="table-container">
        <table>
            <thead><tr><th>Invoice</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Cashier</th><th>Time</th><th>Receipt</th></tr></thead>
            <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td><span class="fw-700" style="font-family:monospace; color:var(--primary);">{{ $sale->invoice_no }}</span></td>
                    <td>{{ $sale->customer_name ?? 'Walk-in' }}</td>
                    <td>{{ $sale->items->count() }}</td>
                    <td class="fw-700">{{ currency() }}{{ number_format($sale->payable_amount, 2) }}</td>
                    <td><span class="badge badge-info">{{ ucfirst($sale->payment_method) }}</span></td>
                    <td style="font-size:12px;">{{ $sale->user->name }}</td>
                    <td style="font-size:12px; color:#64748b;">{{ $sale->created_at->format('H:i') }}</td>
                    <td><a href="{{ route('sales.receipt', $sale) }}" class="btn-icon" target="_blank"><i class="bi bi-printer"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center; padding:40px; color:#94a3b8;">No transactions for this date</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
