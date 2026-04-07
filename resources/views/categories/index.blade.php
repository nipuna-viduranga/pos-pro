@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Categories</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Organize your products into categories</p>
    </div>
    <button onclick="document.getElementById('addCatModal').style.display='flex'" class="btn-primary">
        <i class="bi bi-plus-lg"></i> Add Category
    </button>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr><th>Name</th><th>Description</th><th>Products</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td class="fw-600">{{ $cat->name }}</td>
                    <td style="color: #64748b; font-size: 13px;">{{ $cat->description ?? '—' }}</td>
                    <td><span class="badge badge-primary">{{ $cat->products_count }} products</span></td>
                    <td>
                        <div class="flex gap-2">
                            <button onclick="editCategory({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->description ?? '') }}')" class="btn-icon" title="Edit"><i class="bi bi-pencil"></i></button>
                            <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Delete this category?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon" style="color: var(--danger);" title="Delete"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center; padding: 40px; color: #94a3b8;"><i class="bi bi-tags" style="font-size:32px; display:block; margin-bottom:8px;"></i>No categories yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())<div style="padding: 16px 20px; border-top: 1px solid var(--border-color);">{{ $categories->links() }}</div>@endif
</div>

<!-- Add Modal -->
<div id="addCatModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:9999; backdrop-filter:blur(4px);">
    <div style="background:#fff; border-radius:16px; padding:28px; width:420px; max-width:95vw;">
        <h3 class="fw-700" style="font-size:18px; margin-bottom:20px;" id="modalTitle"><i class="bi bi-tags" style="color:var(--primary);"></i> Add Category</h3>
        <form method="POST" id="catForm" action="{{ route('categories.store') }}">
            @csrf
            <input type="hidden" name="_method" id="methodField">
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" name="name" id="catName" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" id="catDesc" class="form-control" rows="3"></textarea>
            </div>
            <div class="flex gap-2 mt-4">
                <button type="button" onclick="document.getElementById('addCatModal').style.display='none'" class="btn-secondary" style="flex:1; justify-content:center;">Cancel</button>
                <button type="submit" class="btn-primary" style="flex:2; justify-content:center;"><i class="bi bi-check2"></i> Save</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function editCategory(id, name, desc) {
    document.getElementById('catName').value = name;
    document.getElementById('catDesc').value = desc;
    document.getElementById('methodField').value = 'PUT';
    document.getElementById('catForm').action = `/categories/${id}`;
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil" style="color:var(--primary);"></i> Edit Category';
    document.getElementById('addCatModal').style.display = 'flex';
}
</script>
@endpush
@endsection
