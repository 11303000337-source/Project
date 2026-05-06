@extends('layouts.admin')

@section('title', 'Categories Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Categories Management</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-circle"></i> Add Category
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->categories_id }}</td>
                            <td>
                                <img src="{{ data_get($category, 'image_path') ? asset('storage/' . data_get($category, 'image_path')) : 'https://via.placeholder.com/60x60?text=No+Image' }}" alt="{{ $category->name }}" style="width:60px; height:60px; object-fit:cover; border-radius:6px;">
                            </td>
                            <td>{{ $category->name }}</td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td>{{ data_get($category, 'description', '—') }}</td>
                            <td>
                                <span class="badge bg-info">{{ $category->product_count }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($category->created_at)->format('M d, Y') }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick='editCategory({{ $category->categories_id }}, @json($category->name), @json(data_get($category, 'description', '')), @json(data_get($category, 'image_path', '')))'>
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                @if($category->product_count == 0)
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category->categories_id) }}" class="d-inline" onsubmit="return confirm('Delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Cannot delete category with products">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="text-muted">No categories found.</div>
                                <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                                    Create your first category
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" accept="image/*" class="form-control">
                        <small class="text-muted">Optional category image (recommended for homepage and navigation cards).</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Optional description"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" id="editCategoryForm" enctype="multipart/form-data">
                @csrf
                @method('POST')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" id="editCategoryName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Existing Image</label>
                        <div class="mb-2">
                            <img id="editCategoryImagePreview" src="https://via.placeholder.com/120x90?text=No+Image" alt="Category image" style="width:120px; height:90px; object-fit:cover; border-radius:6px;">
                        </div>
                        <label class="form-label">Replace Image</label>
                        <input type="file" name="image" accept="image/*" class="form-control">
                        <small class="text-muted">Upload a new image to replace the current one.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" id="editCategoryDescription" placeholder="Optional description"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCategory(id, name, description, imagePath) {
    document.getElementById('editCategoryForm').action = '{{ url("/admin/categories") }}/' + id;
    document.getElementById('editCategoryName').value = name;
    document.getElementById('editCategoryDescription').value = description || '';
    document.getElementById('editCategoryImagePreview').src = imagePath ? '{{ asset('storage') }}/' + imagePath : 'https://via.placeholder.com/120x90?text=No+Image';

    new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
}
</script>
@endsection