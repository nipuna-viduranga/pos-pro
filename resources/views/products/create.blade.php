@extends('layouts.app')
@section('title', 'Add Product')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Add New Product</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Fill in the details to add a product to your inventory</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-2 gap-4">
        <!-- Main Info -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="card">
                <div class="card-header"><span class="card-title"><i class="bi bi-box-seam" style="color: var(--primary);"></i> Product Details</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Product Name <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Coca Cola 500ml">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category <span style="color: var(--danger);">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-2 gap-3">
                        <div class="form-group">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-control" value="{{ old('sku') }}" placeholder="Auto-generated if empty">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Barcode</label>
                            <input type="text" name="barcode" class="form-control" value="{{ old('barcode') }}" placeholder="Scan or type">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Optional product description">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Product Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing & Stock -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="card">
                <div class="card-header"><span class="card-title"><i class="bi bi-currency-dollar" style="color: var(--success);"></i> Pricing</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Cost Price (Purchase Price) <span style="color: var(--danger);">*</span></label>
                        <input type="number" name="cost_price" class="form-control" value="{{ old('cost_price', 0) }}" step="0.01" min="0" required id="costPrice" oninput="calcMargin()">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Selling Price <span style="color: var(--danger);">*</span></label>
                        <input type="number" name="selling_price" class="form-control" value="{{ old('selling_price', 0) }}" step="0.01" min="0" required id="sellPrice" oninput="calcMargin()">
                    </div>
                    <div class="card" style="background: linear-gradient(135deg, rgba(99,102,241,0.08), rgba(14,165,233,0.08)); border: 1px solid rgba(99,102,241,0.2);">
                        <div class="card-body" style="padding: 14px;">
                            <div class="flex justify-between items-center">
                                <span style="font-size: 13px; color: #64748b;">Profit per Item</span>
                                <span class="fw-700" style="color: var(--success); font-size: 16px;" id="profitDisplay">{{ currency() }}0.00</span>
                            </div>
                            <div class="flex justify-between items-center mt-4">
                                <span style="font-size: 13px; color: #64748b;">Profit Margin</span>
                                <span class="fw-700" style="font-size: 16px;" id="marginDisplay">0%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span class="card-title"><i class="bi bi-boxes" style="color: var(--warning);"></i> Stock</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Initial Stock Quantity <span style="color: var(--danger);">*</span></label>
                        <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', 0) }}" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Low Stock Alert Threshold</label>
                        <input type="number" name="low_stock_threshold" class="form-control" value="{{ old('low_stock_threshold', 10) }}" min="0">
                        <small class="text-muted" style="font-size: 11px; margin-top: 4px; display: block;">You'll be alerted when stock falls below this number</small>
                    </div>
                    <div class="form-group">
                        <label class="flex items-center gap-2" style="cursor: pointer;">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} style="width: 16px; height: 16px; accent-color: var(--primary);">
                            <span class="fw-600" style="font-size: 14px;">Active (visible in POS)</span>
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 14px;">
                <i class="bi bi-plus-circle-fill"></i> Create Product
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
function calcMargin() {
    const cost = parseFloat(document.getElementById('costPrice').value) || 0;
    const sell = parseFloat(document.getElementById('sellPrice').value) || 0;
    const profit = sell - cost;
    const margin = sell > 0 ? ((profit / sell) * 100).toFixed(1) : 0;
    document.getElementById('profitDisplay').textContent = '{{ currency() }}' + profit.toFixed(2);
    document.getElementById('profitDisplay').style.color = profit >= 0 ? 'var(--success)' : 'var(--danger)';
    document.getElementById('marginDisplay').textContent = margin + '%';
    document.getElementById('marginDisplay').style.color = margin >= 20 ? 'var(--success)' : margin >= 10 ? 'var(--warning)' : 'var(--danger)';
}
calcMargin();
</script>
@endpush
@endsection
