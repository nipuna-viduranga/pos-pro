@extends('layouts.app')
@section('title', 'Refunds')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Refunds</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Manage product returns and refunds</p>
    </div>
    <a href="{{ route('refunds.create') }}" class="btn-primary"><i class="bi bi-arrow-return-left"></i> New Refund</a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Refund #</th>
                    <th>Invoice #</th>
                    <th>Total Refunded</th>
                    <th>Reason</th>
                    <th>Cashier</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($refunds as $r)
                <tr>
                    <td class="fw-700" style="font-family: monospace; color: var(--danger);">RF-{{ str_pad($r->id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td><a href="{{ route('sales.show', $r->sale_id) }}" style="text-decoration:none; color:var(--primary); font-family:monospace;" class="fw-600">{{ $r->sale->invoice_no }}</a></td>
                    <td class="fw-700 text-danger">{{ currency() }}{{ number_format($r->total_refunded, 2) }}</td>
                    <td style="font-size:12px;">{{ Str::limit($r->reason, 30) }}</td>
                    <td style="font-size:12px;">{{ $r->user->name }}</td>
                    <td style="font-size:12px; color:#64748b;">{{ $r->created_at->format('M d, Y H:i') }}</td>
                    <td><a href="{{ route('refunds.show', $r) }}" class="btn-icon"><i class="bi bi-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center; padding: 40px; color:#94a3b8;"><i class="bi bi-arrow-return-left" style="font-size:32px; display:block; margin-bottom:8px;"></i>No refunds recorded</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($refunds->hasPages())<div style="padding: 16px 20px; border-top: 1px solid var(--border-color);">{{ $refunds->links() }}</div>@endif
</div>
@endsection
