@extends('layouts.app')
@section('title', 'Refund Details')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Refund Note</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">RF-{{ str_pad($refund->id, 6, '0', STR_PAD_LEFT) }}</p>
    </div>
    <a href="{{ route('refunds.index') }}" class="btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="grid grid-2 gap-4 mb-4">
    <div class="card">
        <div class="card-header"><span class="card-title">Refund Info</span></div>
        <div class="card-body">
            <div class="mb-2"><span class="text-muted">Original Invoice:</span> <a href="{{ route('sales.show', $refund->sale_id) }}" class="fw-700" style="text-decoration:none;">{{ $refund->sale->invoice_no }}</a></div>
            <div class="mb-2"><span class="text-muted">Date Processed:</span> <span>{{ $refund->created_at->format('M d, Y H:i') }}</span></div>
            <div class="mb-2"><span class="text-muted">Processed By:</span> <span>{{ $refund->user->name }}</span></div>
            <div class="mb-2"><span class="text-muted">Stock Returned:</span> {!! $refund->returned_to_stock ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-danger">No (Discarded)</span>' !!}</div>
            <div class="mt-4"><span class="text-muted">Reason:</span> <span class="fw-600">{{ $refund->reason }}</span></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">Refunded Items</span></div>
    <div class="table-container">
        <table>
            <thead><tr><th>Product</th><th>Price</th><th>Qty Refunded</th><th>Subtotal Refunded</th></tr></thead>
            <tbody>
                @foreach($refund->items as $item)
                <tr>
                    <td class="fw-600">{{ $item->saleItem->product->name }}</td>
                    <td>{{ currency() }}{{ number_format($item->refund_amount / $item->quantity, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="fw-700 text-danger">{{ currency() }}{{ number_format($item->refund_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" style="text-align:right;">Total Refund Issued:</th>
                    <th style="font-size:18px; color:var(--danger);">{{ currency() }}{{ number_format($refund->total_refunded, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
