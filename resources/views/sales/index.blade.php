@extends('layouts.app')
@section('title', 'Invoice History')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Invoice History</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">View and manage all past transactions</p>
    </div>
</div>

<!-- Filters -->
<div class="card mb-6">
    <div class="card-body" style="padding: 14px 20px;">
        <form method="GET" class="flex gap-3 items-center" style="flex-wrap: wrap;">
            <div style="position: relative; flex: 1; min-width: 200px;">
                <i class="bi bi-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
                <input name="search" type="text" class="form-control" style="padding-left: 36px;" placeholder="Invoice no. or customer..." value="{{ request('search') }}">
            </div>
            <input type="date" name="date_from" class="form-control" style="width: auto;" value="{{ request('date_from') }}" placeholder="From">
            <input type="date" name="date_to" class="form-control" style="width: auto;" value="{{ request('date_to') }}" placeholder="To">
            <button type="submit" class="btn-primary btn-sm">Filter</button>
            <a href="{{ route('sales.index') }}" class="btn-secondary btn-sm">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Invoices ({{ $sales->total() }})</span>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Cashier</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td><span class="fw-700" style="font-family: monospace; color: var(--primary);">{{ $sale->invoice_no }}</span></td>
                    <td>{{ $sale->customer_name ?? '<span class="text-muted">Walk-in</span>' }}</td>
                    <td>{{ $sale->items()->count() }}</td>
                    <td class="fw-700">{{ currency() }}{{ number_format($sale->payable_amount, 2) }}</td>
                    <td><span class="badge badge-info">{{ ucfirst($sale->payment_method) }}</span></td>
                    <td><span class="badge {{ $sale->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($sale->payment_status) }}</span></td>
                    <td style="font-size: 12px;">{{ $sale->user->name }}</td>
                    <td style="font-size: 12px; color: #64748b;">{{ $sale->created_at->format('M d, Y H:i') }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('sales.show', $sale) }}" class="btn-icon" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('sales.receipt', $sale) }}" class="btn-icon" title="Print" target="_blank"><i class="bi bi-printer"></i></a>
                            <a href="{{ route('sales.pdf', $sale) }}" class="btn-icon" title="PDF"><i class="bi bi-file-pdf"></i></a>
                            <a href="{{ route('refunds.create', ['sale_id' => $sale->id]) }}" class="btn-icon" title="Refund"><i class="bi bi-arrow-return-left"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 40px; color: #94a3b8;">
                        <i class="bi bi-receipt" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                        No invoices found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($sales->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid var(--border-color);">{{ $sales->links() }}</div>
    @endif
</div>
@endsection
