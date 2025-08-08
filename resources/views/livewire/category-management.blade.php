<div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Category Management</h3>
                    <button class="btn btn-outline-info btn-sm" wire:click="testConnection">
                        <i class="fas fa-wifi"></i> Test API Connection
                    </button>
                </div>
                <div class="card-body">
                    <!-- Flash Messages -->
                    @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Add New Category Form -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Add New Category</h5>
                                </div>
                                <div class="card-body">
                                    <form wire:submit.prevent="addCategory">
                                        <div class="mb-3">
                                            <label for="categoryName" class="form-label">Category Name</label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('categoryName') is-invalid @enderror" 
                                                id="categoryName" 
                                                wire:model="categoryName" 
                                                placeholder="Enter category name"
                                                maxlength="100"
                                            >
                                            @error('categoryName')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Add Category
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Categories List -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        Existing Categories 
                                        <span class="badge bg-secondary">{{ count($categories) }}</span>
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if(count($categories) > 0)
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th width="50">#</th>
                                                        <th>Category Name</th>
                                                        <th>ID</th>
                                                        <th width="200">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($categories as $index => $category)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>
                                                                @if($editingCategoryId === $category['_id'])
                                                                    <div class="input-group">
                                                                        <input 
                                                                            type="text" 
                                                                            class="form-control @error('editingCategoryName') is-invalid @enderror" 
                                                                            wire:model="editingCategoryName"
                                                                            maxlength="100"
                                                                        >
                                                                        @error('editingCategoryName')
                                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>
                                                                @else
                                                                    <span class="fw-bold">{{ $category['category'] }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <code class="text-muted">{{ $category['_id'] }}</code>
                                                            </td>
                                                            <td>
                                                                @if($editingCategoryId === $category['_id'])
                                                                    <button 
                                                                        class="btn btn-success btn-sm" 
                                                                        wire:click="updateCategory"
                                                                        title="Save changes"
                                                                    >
                                                                        <i class="fas fa-save"></i> Save
                                                                    </button>
                                                                    <button 
                                                                        class="btn btn-secondary btn-sm" 
                                                                        wire:click="cancelEdit"
                                                                        title="Cancel editing"
                                                                    >
                                                                        <i class="fas fa-times"></i> Cancel
                                                                    </button>
                                                                @else
                                                                    <button 
                                                                        class="btn btn-outline-primary btn-sm" 
                                                                        wire:click="editCategory('{{ $category['_id'] }}')"
                                                                        title="Edit category"
                                                                    >
                                                                        <i class="fas fa-edit"></i> Edit
                                                                    </button>
                                                                    <button 
                                                                        class="btn btn-outline-danger btn-sm" 
                                                                        wire:click="deleteCategory('{{ $category['_id'] }}')"
                                                                        onclick="return confirm('Are you sure you want to delete this category? This action cannot be undone.')"
                                                                        title="Delete category"
                                                                    >
                                                                        <i class="fas fa-trash"></i> Delete
                                                                    </button>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No categories found. Add your first category above.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
