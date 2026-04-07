@extends('layouts.app')
@section('title', 'Edit Product')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Edit Product</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Update details for: {{ $product->name }}</p>
    </div>
    <a href="{{ route('products.show', $product) }}" class="btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="grid grid-2 gap-4">
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="card">
                <div class="card-header"><span class="card-title"><i class="bi bi-box-seam" style="color: var(--primary);"></i> Product Details</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Product Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-2 gap-3">
                        <div class="form-group">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Barcode</label>
                            <input type="text" name="barcode" class="form-control" value="{{ old('barcode', $product->barcode) }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Product Image</label>
                        @if($product->image_path)
                        <div class="mb-4"><img src="{{ asset('storage/'.$product->image_path) }}" style="height: 80px; border-radius: 10px;"></div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted" style="font-size: 11px;">Leave blank to keep current image</small>
                    </div>
                </div>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="card">
                <div class="card-header"><span class="card-title"><i class="bi bi-currency-dollar" style="color: var(--success);"></i> Pricing</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Cost Price *</label>
                        <input type="number" name="cost_price" class="form-control" value="{{ old('cost_price', $product->cost_price) }}" step="0.01" min="0" required id="costPrice" oninput="calcMargin()">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Selling Price *</label>
                        <input type="number" name="selling_price" class="form-control" value="{{ old('selling_price', $product->selling_price) }}" step="0.01" min="0" required id="sellPrice" oninput="calcMargin()">
                    </div>
                    <div class="card" style="background: rgba(99,102,241,0.06);">
                        <div class="card-body" style="padding: 14px;">
                            <div class="flex justify-between"><span style="font-size: 13px; color: #64748b;">Profit per Item</span><span class="fw-700 text-success" id="profitDisplay">{{ currency() }}0.00</span></div>
                            <div class="flex justify-between mt-4"><span style="font-size: 13px; color: #64748b;">Profit Margin</span><span class="fw-700" id="marginDisplay">0%</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><span class="card-title"><i class="bi bi-boxes" style="color: var(--warning);"></i> Stock</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Stock Quantity *</label>
                        <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required>
                        <small class="text-muted" style="font-size: 11px;">To log stock movements, use the stock adjustment feature on the product page.</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Low Stock Threshold</label>
                        <input type="number" name="low_stock_threshold" class="form-control" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" min="0">
                    </div>
                    <div class="form-group">
                        <label class="flex items-center gap-2" style="cursor: pointer;">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} style="width: 16px; height: 16px; accent-color: var(--primary);">
                            <span class="fw-600" style="font-size: 14px;">Active</span>
                        </label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 14px;">
                <i class="bi bi-save2-fill"></i> Update Product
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
}
calcMargin();
</script>
@endpush
@endsection
