@extends('layouts.app')
@section('title', 'Suppliers')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Suppliers</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Manage your supply chain partners</p>
    </div>
    <button onclick="document.getElementById('addModal').style.display='flex'" class="btn-primary">
        <i class="bi bi-plus-lg"></i> Add Supplier
    </button>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead><tr><th>Name</th><th>Contact Person</th><th>Phone</th><th>Email</th><th>Purchases</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($suppliers as $s)
                <tr>
                    <td class="fw-600">{{ $s->name }}</td>
                    <td>{{ $s->contact_person ?? '—' }}</td>
                    <td>{{ $s->phone ?? '—' }}</td>
                    <td>{{ $s->email ?? '—' }}</td>
                    <td><span class="badge badge-primary">{{ $s->purchases_count }} orders</span></td>
                    <td>
                        <div class="flex gap-2">
                            <button onclick="editSupplier({{ $s->id }}, '{{ addslashes($s->name) }}', '{{ addslashes($s->contact_person ?? '') }}', '{{ $s->phone }}', '{{ $s->email }}', '{{ addslashes($s->address ?? '') }}')" class="btn-icon"><i class="bi bi-pencil"></i></button>
                            <form method="POST" action="{{ route('suppliers.destroy', $s) }}" onsubmit="return confirm('Delete this supplier?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon" style="color:var(--danger);"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center; padding:40px; color:#94a3b8;"><i class="bi bi-truck" style="font-size:32px; display:block; margin-bottom:8px;"></i>No suppliers yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="addModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:9999; backdrop-filter:blur(4px);">
    <div style="background:#fff; border-radius:16px; padding:28px; width:480px; max-width:95vw; max-height:90vh; overflow-y:auto;">
        <h3 class="fw-700" style="font-size:18px; margin-bottom:20px;" id="modalTitle"><i class="bi bi-truck" style="color:var(--primary);"></i> Add Supplier</h3>
        <form method="POST" id="supplierForm" action="{{ route('suppliers.store') }}">
            @csrf <input type="hidden" name="_method" id="methodField">
            <div class="grid grid-2 gap-3">
                <div class="form-group" style="grid-column: 1/-1;">
                    <label class="form-label">Company Name *</label>
                    <input type="text" name="name" id="sName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Contact Person</label>
                    <input type="text" name="contact_person" id="sContact" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" id="sPhone" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="sEmail" class="form-control">
                </div>
                <div class="form-group" style="grid-column: 1/-1;">
                    <label class="form-label">Address</label>
                    <textarea name="address" id="sAddress" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="flex gap-2 mt-4">
                <button type="button" onclick="document.getElementById('addModal').style.display='none'" class="btn-secondary" style="flex:1; justify-content:center;">Cancel</button>
                <button type="submit" class="btn-primary" style="flex:2; justify-content:center;"><i class="bi bi-check2"></i> Save</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function editSupplier(id, name, contact, phone, email, address) {
    document.getElementById('sName').value = name;
    document.getElementById('sContact').value = contact;
    document.getElementById('sPhone').value = phone;
    document.getElementById('sEmail').value = email;
    document.getElementById('sAddress').value = address;
    document.getElementById('methodField').value = 'PUT';
    document.getElementById('supplierForm').action = `/suppliers/${id}`;
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil" style="color:var(--primary);"></i> Edit Supplier';
    document.getElementById('addModal').style.display = 'flex';
}
</script>
@endpush
@endsection
