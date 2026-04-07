@extends('layouts.app')
@section('title', 'Sale Details')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Invoice Details</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">{{ $sale->invoice_no }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('sales.receipt', $sale) }}" class="btn-primary" target="_blank"><i class="bi bi-printer"></i> Print Receipt</a>
        <a href="{{ route('sales.pdf', $sale) }}" class="btn-secondary"><i class="bi bi-file-pdf"></i> PDF</a>
        <a href="{{ route('sales.index') }}" class="btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

<div class="grid grid-2 gap-4 mb-6">
    <div class="card">
        <div class="card-header"><span class="card-title">Transaction Info</span></div>
        <div class="card-body">
            <div class="mb-2"><span class="text-muted">Invoice No:</span> <span class="fw-700" style="font-family: monospace;">{{ $sale->invoice_no }}</span></div>
            <div class="mb-2"><span class="text-muted">Date:</span> <span>{{ $sale->created_at->format('M d, Y H:i') }}</span></div>
            <div class="mb-2"><span class="text-muted">Cashier:</span> <span>{{ $sale->user->name }}</span></div>
            <div class="mb-2"><span class="text-muted">Branch:</span> <span class="badge badge-info">{{ $sale->branch->name }}</span></div>
            <div class="mb-2"><span class="text-muted">Customer:</span> <span>{{ $sale->customer_name ?? 'Walk-in' }}</span></div>
            @if($sale->customer_phone)
            <div class="mb-2"><span class="text-muted">Phone:</span> <span>{{ $sale->customer_phone }}</span></div>
            @endif
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">Payment Info</span></div>
        <div class="card-body">
            <div class="mb-2"><span class="text-muted">Status:</span> <span class="badge {{ $sale->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($sale->payment_status) }}</span></div>
            <div class="mb-2"><span class="text-muted">Method:</span> <span class="badge badge-primary">{{ ucfirst($sale->payment_method) }}</span></div>
            <div class="mb-2"><span class="text-muted">Total Paid:</span> <span class="fw-700 text-success">{{ currency() }}{{ number_format($sale->paid_amount, 2) }}</span></div>
            <div class="mb-2"><span class="text-muted">Change Given:</span> <span class="fw-600">{{ currency() }}{{ number_format($sale->change_amount, 2) }}</span></div>
            
            @if($sale->refunds()->exists())
            <div class="mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
                <div class="text-danger fw-700 mb-2"><i class="bi bi-exclamation-circle"></i> Refunds processed against this invoice</div>
                @foreach($sale->refunds as $rf)
                <div style="font-size: 13px;">
                    <a href="{{ route('refunds.show', $rf) }}" class="fw-600 text-danger" style="text-decoration:none;">RF-{{ str_pad($rf->id, 6, '0', STR_PAD_LEFT) }}</a> 
                    — {{ currency() }}{{ number_format($rf->total_refunded, 2) }} ({{ $rf->created_at->format('M d, Y') }})
                </div>
                @endforeach
            </div>
            @else
            <div class="mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
                <a href="{{ route('refunds.create', ['invoice_no' => $sale->invoice_no]) }}" class="btn-danger btn-sm"><i class="bi bi-arrow-return-left"></i> Initiate Refund</a>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">Purchased Items</span></div>
    <div class="table-container">
        <table>
            <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Discount</th><th>Subtotal</th></tr></thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td>
                        <div class="fw-600">{{ $item->product->name }}</div>
                        @if($item->refunded_quantity > 0)
                        <span class="badge badge-danger" style="font-size:9px;">{{ $item->refunded_quantity }} refunded</span>
                        @endif
                    </td>
                    <td>{{ currency() }}{{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ currency() }}{{ number_format($item->discount_amount, 2) }}</td>
                    <td class="fw-700">{{ currency() }}{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="4" style="text-align:right;">Subtotal:</td><td class="fw-600">{{ currency() }}{{ number_format($sale->total_amount, 2) }}</td></tr>
                @if($sale->discount_amount > 0)
                <tr><td colspan="4" style="text-align:right; color:var(--danger);">Discount:</td><td class="fw-600 text-danger">-{{ currency() }}{{ number_format($sale->discount_amount, 2) }}</td></tr>
                @endif
                @if($sale->tax_amount > 0)
                <tr><td colspan="4" style="text-align:right;">Tax:</td><td class="fw-600">{{ currency() }}{{ number_format($sale->tax_amount, 2) }}</td></tr>
                @endif
                <tr>
                    <th colspan="4" style="text-align:right;">Grand Total:</th>
                    <th style="font-size:18px; color:var(--primary);">{{ currency() }}{{ number_format($sale->payable_amount, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
