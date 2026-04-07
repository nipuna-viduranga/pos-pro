@extends('layouts.app')
@section('title', 'Users')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">User Management</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Manage system users, roles, and branch assignments</p>
    </div>
    <button onclick="document.getElementById('addModal').style.display='flex'" class="btn-primary">
        <i class="bi bi-person-plus"></i> Add User
    </button>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Branch</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 600; font-size: 14px;">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <span class="fw-600">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td style="color: #64748b;">{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->role === 'admin' ? 'badge-primary' : ($user->role === 'manager' ? 'badge-success' : 'badge-info') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>
                        @if($user->branch)
                        <span class="badge" style="background: rgba(14,165,233,0.1); color: #0284c7;"><i class="bi bi-building"></i> {{ $user->branch->name }}</span>
                        @else
                        <span class="text-muted" style="font-size:12px;">All Branches (Admin)</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <button onclick="editUser({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}', '{{ $user->branch_id }}')" class="btn-icon"><i class="bi bi-pencil"></i></button>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon" style="color:var(--danger);"><i class="bi bi-trash3"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($users->hasPages())<div style="padding: 16px 20px; border-top: 1px solid var(--border-color);">{{ $users->links() }}</div>@endif
</div>

<!-- Modal -->
<div id="addModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:9999; backdrop-filter:blur(4px);">
    <div style="background:#fff; border-radius:16px; padding:28px; width:480px; max-width:95vw;">
        <h3 class="fw-700" style="font-size:18px; margin-bottom:20px;" id="modalTitle"><i class="bi bi-person-plus" style="color:var(--primary);"></i> Add User</h3>
        <form method="POST" id="userForm" action="{{ route('users.store') }}">
            @csrf <input type="hidden" name="_method" id="methodField">
            <div class="grid grid-2 gap-3">
                <div class="form-group" style="grid-column: 1/-1;">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" id="uName" class="form-control" required>
                </div>
                <div class="form-group" style="grid-column: 1/-1;">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" id="uEmail" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Role *</label>
                    <select name="role" id="uRole" class="form-control" required onchange="toggleBranch(this.value)">
                        <option value="cashier">Cashier</option>
                        <option value="manager">Manager</option>
                        <option value="admin">System Admin</option>
                    </select>
                </div>
                <div class="form-group" id="branchSelectGroup">
                    <label class="form-label">Assigned Branch</label>
                    <select name="branch_id" id="uBranch" class="form-control">
                        <option value="">Select Branch</option>
                        @foreach(\App\Models\Branch::where('is_active', true)->get() as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" id="pwLabel">Password *</label>
                    <input type="password" name="password" id="uPass" class="form-control" minlength="8">
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="uPassConfirm" class="form-control" minlength="8">
                </div>
            </div>
            <div class="flex gap-2 mt-4">
                <button type="button" onclick="document.getElementById('addModal').style.display='none'" class="btn-secondary" style="flex:1; justify-content:center;">Cancel</button>
                <button type="submit" class="btn-primary" style="flex:2; justify-content:center;"><i class="bi bi-check2"></i> Save User</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleBranch(role) {
    document.getElementById('branchSelectGroup').style.display = role === 'admin' ? 'none' : 'block';
}

function editUser(id, name, email, role, branch_id) {
    document.getElementById('uName').value = name;
    document.getElementById('uEmail').value = email;
    document.getElementById('uRole').value = role;
    document.getElementById('uBranch').value = branch_id || '';
    toggleBranch(role);

    document.getElementById('uPass').required = false;
    document.getElementById('pwLabel').innerHTML = 'Password <small style="color:#94a3b8;font-weight:normal;">(Leave blank to keep current)</small>';

    document.getElementById('methodField').value = 'PUT';
    document.getElementById('userForm').action = `/users/${id}`;
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil" style="color:var(--primary);"></i> Edit User';
    document.getElementById('addModal').style.display = 'flex';
}

// Reset form when adding
document.querySelector('[onclick*="addModal_display=\'flex\'"]').addEventListener('click', () => {
    document.getElementById('userForm').reset();
    document.getElementById('methodField').value = '';
    document.getElementById('userForm').action = `{{ route('users.store') }}`;
    document.getElementById('uPass').required = true;
    document.getElementById('pwLabel').textContent = 'Password *';
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus" style="color:var(--primary);"></i> Add User';
    toggleBranch('cashier');
});
</script>
@endpush
@endsection
