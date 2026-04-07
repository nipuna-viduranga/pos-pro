@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">{{ $product->name }}</h2>
        <div class="flex items-center gap-2 mt-4">
            <span class="badge badge-info">{{ $product->category->name }}</span>
            <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span>
            @if($product->is_low_stock) <span class="badge badge-warning">⚠ Low Stock</span> @endif
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('products.barcode', $product) }}" class="btn-secondary" target="_blank"><i class="bi bi-upc-scan"></i> Print Barcode</a>
        <a href="{{ route('products.edit', $product) }}" class="btn-primary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
</div>

<div class="grid grid-3 gap-4 mb-6">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(14,165,233,0.1);"><i class="bi bi-cash-coin" style="color: var(--secondary);"></i></div>
        <div><div class="stat-value" style="color: var(--secondary); font-size: 22px;">{{ currency() }}{{ number_format($product->selling_price, 2) }}</div><div class="stat-label">Selling Price</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16,185,129,0.1);"><i class="bi bi-graph-up" style="color: var(--success);"></i></div>
        <div><div class="stat-value" style="color: var(--success); font-size: 22px;">{{ currency() }}{{ number_format($product->profit_per_item, 2) }}</div><div class="stat-label">Profit/Item ({{ $product->profit_margin }}%)</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: {{ $product->stock_quantity == 0 ? 'rgba(239,68,68,0.1)' : ($product->is_low_stock ? 'rgba(245,158,11,0.1)' : 'rgba(16,185,129,0.1)') }};"><i class="bi bi-boxes" style="color: {{ $product->stock_quantity == 0 ? 'var(--danger)' : ($product->is_low_stock ? 'var(--warning)' : 'var(--success)') }};"></i></div>
        <div><div class="stat-value" style="font-size: 22px; color: {{ $product->stock_quantity == 0 ? 'var(--danger)' : ($product->is_low_stock ? 'var(--warning)' : 'var(--success)') }};">{{ $product->stock_quantity }}</div><div class="stat-label">Current Stock</div></div>
    </div>
</div>

<div class="grid grid-2 gap-4">
    <!-- Product Info -->
    <div style="display: flex; flex-direction: column; gap: 16px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Product Information</span></div>
            <div class="card-body">
                <table style="width:100%;">
                    <tr><td style="padding: 8px 0; color: #64748b; width: 140px; font-size: 13px;">SKU</td><td class="fw-600" style="font-family: monospace;">{{ $product->sku }}</td></tr>
                    <tr><td style="padding: 8px 0; color: #64748b; font-size: 13px;">Barcode</td><td class="fw-600" style="font-family: monospace;">{{ $product->barcode ?? 'N/A' }}</td></tr>
                    <tr><td style="padding: 8px 0; color: #64748b; font-size: 13px;">Cost Price</td><td class="fw-600">{{ currency() }}{{ number_format($product->cost_price, 2) }}</td></tr>
                    <tr><td style="padding: 8px 0; color: #64748b; font-size: 13px;">Selling Price</td><td class="fw-600">{{ currency() }}{{ number_format($product->selling_price, 2) }}</td></tr>
                    <tr><td style="padding: 8px 0; color: #64748b; font-size: 13px;">Low Stock At</td><td class="fw-600">{{ $product->low_stock_threshold }} units</td></tr>
                    <tr><td style="padding: 8px 0; color: #64748b; font-size: 13px;">Description</td><td style="font-size: 13px;">{{ $product->description ?: 'N/A' }}</td></tr>
                </table>
            </div>
        </div>

        <!-- Stock Adjustment -->
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="bi bi-arrow-left-right" style="color: var(--primary);"></i> Adjust Stock</span></div>
            <div class="card-body">
                <form method="POST" action="{{ route('products.adjustStock', $product) }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Adjustment Type</label>
                        <select name="type" class="form-select">
                            <option value="in">Stock In (Add)</option>
                            <option value="out">Stock Out (Remove)</option>
                            <option value="adjustment">Manual Adjustment (Set)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" min="1" required placeholder="Enter quantity">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Notes (optional)</label>
                        <input type="text" name="notes" class="form-control" placeholder="Reason for adjustment">
                    </div>
                    <button type="submit" class="btn-primary"><i class="bi bi-check2-circle"></i> Apply Adjustment</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Stock History -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-clock-history" style="color: var(--primary);"></i> Stock History</span>
            <span class="badge badge-primary">{{ $stockHistory->total() }} entries</span>
        </div>
        <div class="table-container" style="max-height: 500px; overflow-y: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Qty</th>
                        <th>Reason</th>
                        <th>By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockHistory as $movement)
                    <tr>
                        <td style="font-size: 12px; color: #64748b;">{{ $movement->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            <span class="badge {{ $movement->type === 'in' ? 'badge-success' : ($movement->type === 'out' ? 'badge-danger' : 'badge-warning') }}">
                                {{ ucfirst($movement->type) }}
                            </span>
                        </td>
                        <td class="fw-700 {{ $movement->type === 'in' ? 'text-success' : 'text-danger' }}">
                            {{ $movement->type === 'in' ? '+' : '-' }}{{ abs($movement->quantity) }}
                        </td>
                        <td style="font-size: 12px;">{{ ucfirst($movement->reason) }}</td>
                        <td style="font-size: 12px;">{{ $movement->user->name }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align: center; padding: 30px; color: #94a3b8;">No stock movements yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($stockHistory->hasPages())
        <div style="padding: 12px 16px; border-top: 1px solid var(--border-color);">{{ $stockHistory->links() }}</div>
        @endif
    </div>
</div>
@endsection
