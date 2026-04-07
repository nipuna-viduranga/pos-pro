@extends('layouts.app')
@section('title', 'Products')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Products</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Manage your inventory and product catalog</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('products.create') }}" class="btn-primary"><i class="bi bi-plus-lg"></i> Add Product</a>
    </div>
</div>

<!-- Search & Filters -->
<div class="card mb-6">
    <div class="card-body" style="padding: 14px 20px;">
        <form method="GET" class="flex gap-3 items-center" style="flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px; position: relative;">
                <i class="bi bi-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
                <input name="search" type="text" class="form-control" style="padding-left: 36px;" placeholder="Search name, SKU, barcode..." value="{{ request('search') }}">
            </div>
            <select name="category_id" class="form-select" style="width: auto; min-width: 160px;">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="stock_filter" class="form-select" style="width: auto; min-width: 140px;">
                <option value="">All Stock</option>
                <option value="low" {{ request('stock_filter') == 'low' ? 'selected' : '' }}>Low Stock</option>
                <option value="out" {{ request('stock_filter') == 'out' ? 'selected' : '' }}>Out of Stock</option>
            </select>
            <button type="submit" class="btn-primary btn-sm">Filter</button>
            <a href="{{ route('products.index') }}" class="btn-secondary btn-sm">Reset</a>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Product List ({{ $products->total() }})</span>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU / Barcode</th>
                    <th>Category</th>
                    <th>Cost</th>
                    <th>Price</th>
                    <th>Margin</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(14,165,233,0.1)); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                                @if($product->image_path)
                                    <img src="{{ asset('storage/'.$product->image_path) }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                                @else
                                    📦
                                @endif
                            </div>
                            <div>
                                <div class="fw-600" style="font-size: 14px;">{{ $product->name }}</div>
                                <div class="text-muted" style="font-size: 11px;">{{ Str::limit($product->description, 40) }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size: 12px; font-family: monospace; color: #475569;">{{ $product->sku }}</div>
                        @if($product->barcode)
                        <div style="font-size: 11px; color: #94a3b8;">{{ $product->barcode }}</div>
                        @endif
                    </td>
                    <td><span class="badge badge-info">{{ $product->category->name }}</span></td>
                    <td class="fw-600">{{ currency() }}{{ number_format($product->cost_price, 2) }}</td>
                    <td class="fw-700" style="color: var(--primary);">{{ currency() }}{{ number_format($product->selling_price, 2) }}</td>
                    <td>
                        <span class="badge {{ $product->profit_margin >= 20 ? 'badge-success' : ($product->profit_margin >= 10 ? 'badge-warning' : 'badge-danger') }}">
                            {{ $product->profit_margin }}%
                        </span>
                    </td>
                    <td>
                        <span class="fw-700 {{ $product->stock_quantity == 0 ? 'text-danger' : ($product->is_low_stock ? 'text-warning' : 'text-success') }}">
                            {{ $product->stock_quantity }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('products.show', $product) }}" class="btn-icon" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('products.edit', $product) }}" class="btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="{{ route('products.barcode', $product) }}" class="btn-icon" title="Barcode" target="_blank"><i class="bi bi-upc-scan"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 40px; color: #94a3b8;">
                        <i class="bi bi-box-seam" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                        No products found. <a href="{{ route('products.create') }}" style="color: var(--primary);">Add one now</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid var(--border-color);">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
