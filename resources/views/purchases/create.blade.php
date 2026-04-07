@extends('layouts.app')
@section('title', 'New Purchase')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">New Purchase (GRN)</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Receive stock from supplier</p>
    </div>
    <a href="{{ route('purchases.index') }}" class="btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('purchases.store') }}" id="grnForm">
    @csrf
    <div class="grid grid-2 gap-4 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Supplier *</label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Destination Branch *</label>
                    <select name="branch_id" class="form-select" required>
                        @foreach($branches as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Notes / Reference</label>
                    <input type="text" name="notes" class="form-control">
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="form-group mb-0">
                    <label class="form-label">Add Product *</label>
                    <div style="display: flex; gap: 8px;">
                        <select id="productSelect" class="form-select">
                            <option value="">Select Product...</option>
                            @foreach($products as $p)
                            <option value="{{ $p->id }}" data-price="{{ $p->cost_price }}">{{ $p->name }} (SKU: {{ $p->sku }})</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn-secondary" onclick="addProductRow()">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="table-container">
            <table>
                <thead><tr><th>Product</th><th>Cost Price ($)</th><th>Quantity</th><th>Subtotal ($)</th><th></th></tr></thead>
                <tbody id="itemsTable"></tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" style="text-align:right;">Grand Total:</th>
                        <th id="grandTotal" style="font-size:18px; color:var(--primary);">{{ currency() }}0.00</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    
    <button type="submit" class="btn-primary"><i class="bi bi-check2-all"></i> Receive Stock</button>
</form>

@push('scripts')
<script>
let rowIdx = 0;
function addProductRow() {
    const sel = document.getElementById('productSelect');
    if(!sel.value) return;
    const prodName = sel.options[sel.selectedIndex].text;
    const prodId = sel.value;
    const cost = parseFloat(sel.options[sel.selectedIndex].dataset.price);

    const tbody = document.getElementById('itemsTable');
    if(tbody.querySelector(`input[value="${prodId}"]`)) { alert('Product already added'); return; }

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <input type="hidden" name="items[${rowIdx}][product_id]" value="${prodId}">
            <div class="fw-600">${prodName}</div>
        </td>
        <td><input type="number" name="items[${rowIdx}][cost_price]" value="${cost}" step="0.01" min="0" required class="form-control p-cost" oninput="calcTotals()"></td>
        <td><input type="number" name="items[${rowIdx}][quantity]" value="1" min="1" required class="form-control p-qty" oninput="calcTotals()"></td>
        <td class="fw-700 p-subtotal">$${cost.toFixed(2)}</td>
        <td><button type="button" class="btn-icon text-danger" onclick="this.closest('tr').remove(); calcTotals();"><i class="bi bi-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
    rowIdx++;
    calcTotals();
    sel.value = '';
}

function calcTotals() {
    let grand = 0;
    document.querySelectorAll('#itemsTable tr').forEach(tr => {
        const c = parseFloat(tr.querySelector('.p-cost').value) || 0;
        const q = parseInt(tr.querySelector('.p-qty').value) || 0;
        const sub = c * q;
        tr.querySelector('.p-subtotal').textContent = '{{ currency() }}' + sub.toFixed(2);
        grand += sub;
    });
    document.getElementById('grandTotal').textContent = '{{ currency() }}' + grand.toFixed(2);
}

document.getElementById('grnForm').onsubmit = function() {
    if(document.querySelectorAll('#itemsTable tr').length === 0) {
        alert('Add at least one item');
        return false;
    }
    return confirm('Confirm GRN? This will update stock levels.');
};
</script>
@endpush
@endsection
