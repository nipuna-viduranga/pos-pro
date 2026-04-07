@extends('layouts.app')
@section('title', 'Purchase Details')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Purchase Details</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">{{ $purchase->reference_no }}</p>
    </div>
    <a href="{{ route('purchases.index') }}" class="btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="grid grid-2 gap-4 mb-4">
    <div class="card">
        <div class="card-header"><span class="card-title">General Info</span></div>
        <div class="card-body">
            <div class="mb-2"><span class="text-muted">Supplier:</span> <span class="fw-600">{{ $purchase->supplier->name }}</span></div>
            <div class="mb-2"><span class="text-muted">Branch:</span> <span class="badge badge-info">{{ $purchase->branch->name }}</span></div>
            <div class="mb-2"><span class="text-muted">Date:</span> <span>{{ $purchase->created_at->format('M d, Y H:i') }}</span></div>
            <div class="mb-2"><span class="text-muted">Status:</span> <span class="badge badge-success">{{ ucfirst($purchase->status) }}</span></div>
            <div class="mb-2"><span class="text-muted">Received By:</span> <span>{{ $purchase->user->name }}</span></div>
            @if($purchase->notes)
            <div class="mt-4"><span class="text-muted">Notes:</span> <span>{{ $purchase->notes }}</span></div>
            @endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">Received Items</span></div>
    <div class="table-container">
        <table>
            <thead><tr><th>Product</th><th>Cost Price</th><th>Quantity</th><th>Subtotal</th></tr></thead>
            <tbody>
                @foreach($purchase->items as $item)
                <tr>
                    <td class="fw-600">{{ $item->product->name }}</td>
                    <td>{{ currency() }}{{ number_format($item->cost_price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="fw-700">{{ currency() }}{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" style="text-align:right;">Total:</th>
                    <th style="font-size:18px; color:var(--primary);">{{ currency() }}{{ number_format($purchase->total_amount, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
