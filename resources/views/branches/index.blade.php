@extends('layouts.app')
@section('title', 'Branches')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Branch Management</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Manage all store locations</p>
    </div>
    <button onclick="document.getElementById('addModal').style.display='flex'" class="btn-primary">
        <i class="bi bi-plus-lg"></i> Add Branch
    </button>
</div>

<div class="grid grid-3 gap-4 mb-6">
    @foreach($branches as $branch)
    <div class="card" style="border-left: 4px solid {{ $branch->is_active ? 'var(--success)' : 'var(--danger)' }};">
        <div class="card-body">
            <div class="flex justify-between items-center mb-4">
                <div class="fw-700" style="font-size: 16px;">{{ $branch->name }}</div>
                <span class="badge {{ $branch->is_active ? 'badge-success' : 'badge-danger' }}">{{ $branch->is_active ? 'Active' : 'Inactive' }}</span>
            </div>
            @if($branch->address)
            <div class="text-muted" style="font-size: 12px; margin-bottom: 4px;"><i class="bi bi-geo-alt"></i> {{ $branch->address }}</div>
            @endif
            @if($branch->phone)
            <div class="text-muted" style="font-size: 12px; margin-bottom: 4px;"><i class="bi bi-phone"></i> {{ $branch->phone }}</div>
            @endif
            @if($branch->email)
            <div class="text-muted" style="font-size: 12px; margin-bottom: 12px;"><i class="bi bi-envelope"></i> {{ $branch->email }}</div>
            @endif
            <div class="grid grid-2 gap-2" style="margin-bottom: 12px;">
                <div style="text-align:center; padding: 8px; background: var(--body-bg); border-radius: 8px;">
                    <div class="fw-700" style="color:var(--primary);">{{ $branch->users_count }}</div>
                    <div style="font-size:11px; color:#64748b;">Users</div>
                </div>
                <div style="text-align:center; padding: 8px; background: var(--body-bg); border-radius: 8px;">
                    <div class="fw-700" style="color:var(--success);">{{ $branch->sales_count }}</div>
                    <div style="font-size:11px; color:#64748b;">Sales</div>
                </div>
            </div>
            <div class="flex gap-2">
                <button onclick="editBranch({{ $branch->id }}, '{{ addslashes($branch->name) }}', '{{ addslashes($branch->address ?? '') }}', '{{ $branch->phone }}', '{{ $branch->email }}', {{ $branch->is_active ? 1 : 0 }})" class="btn-secondary btn-sm" style="flex:1; justify-content:center;"><i class="bi bi-pencil"></i> Edit</button>
                <a href="{{ route('branches.settings', $branch) }}" class="btn-secondary btn-sm"><i class="bi bi-gear"></i></a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Modal -->
<div id="addModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:9999; backdrop-filter:blur(4px);">
    <div style="background:#fff; border-radius:16px; padding:28px; width:480px; max-width:95vw;">
        <h3 class="fw-700" style="font-size:18px; margin-bottom:20px;" id="modalTitle"><i class="bi bi-building" style="color:var(--primary);"></i> Add Branch</h3>
        <form method="POST" id="branchForm" action="{{ route('branches.store') }}">
            @csrf <input type="hidden" name="_method" id="methodField">
            <div class="form-group">
                <label class="form-label">Branch Name *</label>
                <input type="text" name="name" id="bName" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Address</label>
                <input type="text" name="address" id="bAddress" class="form-control">
            </div>
            <div class="grid grid-2 gap-3">
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" id="bPhone" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="bEmail" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="flex items-center gap-2" style="cursor:pointer;">
                    <input type="checkbox" name="is_active" id="bActive" value="1" checked style="width:16px; height:16px; accent-color:var(--primary);">
                    <span class="fw-600" style="font-size:14px;">Active</span>
                </label>
            </div>
            <div class="flex gap-2 mt-4">
                <button type="button" onclick="document.getElementById('addModal').style.display='none'" class="btn-secondary" style="flex:1; justify-content:center;">Cancel</button>
                <button type="submit" class="btn-primary" style="flex:2; justify-content:center;"><i class="bi bi-check2"></i> Save Branch</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function editBranch(id, name, address, phone, email, isActive) {
    document.getElementById('bName').value = name;
    document.getElementById('bAddress').value = address;
    document.getElementById('bPhone').value = phone;
    document.getElementById('bEmail').value = email;
    document.getElementById('bActive').checked = isActive === 1;
    document.getElementById('methodField').value = 'PUT';
    document.getElementById('branchForm').action = `/branches/${id}`;
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil" style="color:var(--primary);"></i> Edit Branch';
    document.getElementById('addModal').style.display = 'flex';
}
</script>
@endpush
@endsection
