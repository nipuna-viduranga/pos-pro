@extends('layouts.app')
@section('title', 'New Refund')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Process Refund</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Return items and refund payment</p>
    </div>
    <a href="{{ route('refunds.index') }}" class="btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

@if(!isset($sale))
<div class="card mb-6" style="max-width: 500px;">
    <div class="card-body">
        <form method="GET" action="{{ route('refunds.create') }}" class="flex gap-2">
            <input type="text" name="invoice_no" class="form-control" placeholder="Enter Invoice Number (e.g. INV-...)" required>
            <button type="submit" class="btn-primary">Find Invoice</button>
        </form>
    </div>
</div>
@else
<form method="POST" action="{{ route('refunds.store') }}" id="refundForm">
    @csrf
    <input type="hidden" name="sale_id" value="{{ $sale->id }}">
    
    <div class="grid grid-2 gap-4 mb-4">
        <div class="card">
            <div class="card-header"><span class="card-title">Invoice Info</span></div>
            <div class="card-body">
                <div class="flex justify-between mb-2"><span class="text-muted">Invoice No:</span><span class="fw-700" style="font-family:monospace;">{{ $sale->invoice_no }}</span></div>
                <div class="flex justify-between mb-2"><span class="text-muted">Date:</span><span>{{ $sale->created_at->format('M d, Y H:i') }}</span></div>
                <div class="flex justify-between mb-2"><span class="text-muted">Customer:</span><span>{{ $sale->customer_name ?? 'Walk-in' }}</span></div>
                <div class="flex justify-between mb-2"><span class="text-muted">Paid Amount:</span><span class="fw-700">{{ currency() }}{{ number_format($sale->paid_amount, 2) }}</span></div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">Refund Details</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Return to Stock?</label>
                    <div style="display:flex; gap:16px;">
                        <label style="cursor:pointer;"><input type="radio" name="return_to_stock" value="1" checked style="accent-color:var(--primary);"> Yes, put items back in inventory</label>
                        <label style="cursor:pointer;"><input type="radio" name="return_to_stock" value="0" style="accent-color:var(--primary);"> No, discard items (damaged)</label>
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Reason for Refund *</label>
                    <input type="text" name="reason" class="form-control" required placeholder="e.g. Defective product, customer changed mind">
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><span class="card-title">Select Items to Refund</span></div>
        <div class="table-container">
            <table>
                <thead><tr><th><input type="checkbox" id="selectAll" style="accent-color:var(--primary);"></th><th>Product</th><th>Price</th><th>Purchased Qty</th><th>Refund Qty</th><th>Refund Max Total</th></tr></thead>
                <tbody>
                    @php $refundDisabled = false; @endphp
                    @foreach($sale->items as $idx => $item)
                    <tr>
                        <td>
                            @if($item->quantity - ($item->refunded_quantity ?? 0) > 0)
                            <input type="checkbox" name="items[{{ $idx }}][id]" value="{{ $item->id }}" class="item-cb" style="accent-color:var(--primary);" onchange="calcRefund()">
                            @else
                            <i class="bi bi-check-circle-fill text-success" title="Already fully refunded"></i>
                            @endif
                        </td>
                        <td>
                            <div class="fw-600">{{ $item->product->name }}</div>
                            @if(($item->refunded_quantity ?? 0) > 0) <span class="badge badge-warning" style="font-size:9px;">{{ $item->refunded_quantity }} already refunded</span> @endif
                        </td>
                        <td>{{ currency() }}{{ number_format($item->unit_price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>
                            @php $maxQty = $item->quantity - ($item->refunded_quantity ?? 0); @endphp
                            @if($maxQty > 0)
                            <input type="number" name="items[{{ $idx }}][quantity]" value="{{ $maxQty }}" min="1" max="{{ $maxQty }}" class="form-control r-qty" style="width:80px;" oninput="calcRefund()" disabled>
                            <input type="hidden" class="r-price" value="{{ $item->unit_price - ($item->discount_amount / $item->quantity) }}">
                            @else
                            <span>0</span>
                            @endif
                        </td>
                        <td class="fw-700">{{ currency() }}{{ number_format(($item->unit_price * $item->quantity) - $item->discount_amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" style="text-align:right;">Estimated Refund Amount:</th>
                        <th id="estRefundTotal" style="font-size:18px; color:var(--danger);">{{ currency() }}0.00</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    
    <button type="submit" class="btn-primary" id="submitBtn" disabled><i class="bi bi-check2-circle"></i> Process Refund</button>
</form>

@push('scripts')
<script>
document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.item-cb').forEach(cb => cb.checked = this.checked);
    calcRefund();
});

function calcRefund() {
    let est = 0;
    let hasSelected = false;
    document.querySelectorAll('.item-cb').forEach(cb => {
        const qtyInput = cb.closest('tr').querySelector('.r-qty');
        if(qtyInput) qtyInput.disabled = !cb.checked;
        if(cb.checked && qtyInput) {
            hasSelected = true;
            const price = parseFloat(cb.closest('tr').querySelector('.r-price').value) || 0;
            const qty = parseInt(qtyInput.value) || 0;
            est += (price * qty);
        }
    });
    document.getElementById('estRefundTotal').textContent = '{{ currency() }}' + est.toFixed(2);
    document.getElementById('submitBtn').disabled = !hasSelected;
}

document.querySelectorAll('.item-cb').forEach(cb => cb.addEventListener('change', calcRefund));
</script>
@endpush
@endif
@endsection
