@extends('layouts.app')
@section('title', 'Purchases (GRN)')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Purchases (GRN)</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Manage Goods Received Notes and restocks</p>
    </div>
    <a href="{{ route('purchases.create') }}" class="btn-primary"><i class="bi bi-plus-lg"></i> New Purchase</a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Supplier</th>
                    <th>Branch</th>
                    <th>Total Base</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchases as $p)
                <tr>
                    <td class="fw-700" style="font-family: monospace;">{{ $p->reference_no }}</td>
                    <td class="fw-600">{{ $p->supplier->name }}</td>
                    <td><span class="badge badge-info">{{ $p->branch->name }}</span></td>
                    <td class="fw-700">{{ currency() }}{{ number_format($p->total_amount, 2) }}</td>
                    <td><span class="badge badge-success">{{ ucfirst($p->status) }}</span></td>
                    <td style="font-size:12px; color:#64748b;">{{ $p->created_at->format('M d, Y') }}</td>
                    <td><a href="{{ route('purchases.show', $p) }}" class="btn-icon"><i class="bi bi-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center; padding: 40px; color:#94a3b8;"><i class="bi bi-receipt" style="font-size:32px; display:block; margin-bottom:8px;"></i>No purchase records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($purchases->hasPages())<div style="padding: 16px 20px; border-top: 1px solid var(--border-color);">{{ $purchases->links() }}</div>@endif
</div>
@endsection
