@extends('layouts.api-layout')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">{{ $config['name'] }}</h2>
            <p class="text-muted mb-0">{{ $config['description'] }}</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            @if(isset($response_time) && $response_time)
            <small class="text-muted">Response: {{ number_format($response_time * 1000, 0) }}ms</small>
            @endif

            <span class="badge bg-{{ $status === 'online' ? 'success' : 'danger' }} px-3 py-2">
                <i class="bi bi-circle-fill"></i> {{ strtoupper($status) }}
            </span>

            <form action="{{ route('api.refresh', $kelompok_id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
            </form>
        </div>
    </div>

    <!-- Notification Area -->
    <div id="notificationArea"></div>

    @if($status === 'online' && $data)
        {{-- Tabs Navigation with Add Buttons --}}
        <ul class="nav nav-tabs mb-4" id="coffeeTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active d-flex align-items-center" id="kopi-tab" data-bs-toggle="tab" data-bs-target="#kopi" type="button" role="tab">
                    <i class="bi bi-cup-hot me-2"></i> Kopi
                    @if(isset($data['kopi']['data']))
                    <span class="badge bg-primary ms-2">{{ count($data['kopi']['data']) }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link d-flex align-items-center" id="nonkopi-tab" data-bs-toggle="tab" data-bs-target="#nonkopi" type="button" role="tab">
                    <i class="bi bi-cup-straw me-2"></i> NonKopi
                    @if(isset($data['nonkopi']['data']))
                    <span class="badge bg-primary ms-2">{{ count($data['nonkopi']['data']) }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item ms-auto">
                <div class="d-flex gap-2">
                    <button class="btn btn-warning btn-sm" onclick="showCreateModal('kopi')">
                        <i class="bi bi-plus-circle"></i> Add Kopi
                    </button>
                    <button class="btn btn-info btn-sm" onclick="showCreateModal('nonkopi')">
                        <i class="bi bi-plus-circle"></i> Add NonKopi
                    </button>
                </div>
            </li>
        </ul>

        {{-- Tabs Content --}}
        <div class="tab-content" id="coffeeTabsContent">
            {{-- Kopi Tab --}}
            <div class="tab-pane fade show active" id="kopi" role="tabpanel">
                <div class="row g-4">
                    @if(isset($data['kopi']['data']) && is_array($data['kopi']['data']) && count($data['kopi']['data']) > 0)
                        @foreach($data['kopi']['data'] as $item)
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="card h-100 coffee-card">
                                @if(isset($item['image']) && $item['image'])
                                <img src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : 'https://via.placeholder.com/300x200?text=' . urlencode($item['name']) }}"
                                     class="card-img-top"
                                     alt="{{ $item['name'] }}"
                                     style="height: 200px; object-fit: cover;"
                                     onerror="this.src='https://via.placeholder.com/300x200?text={{ urlencode($item['name']) }}'">
                                @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-cup-hot" style="font-size: 3rem; color: #8B4513;"></i>
                                </div>
                                @endif

                                <div class="card-body">
                                    <span class="badge bg-warning text-dark mb-2">
                                        <i class="bi bi-tag-fill"></i> {{ $item['category'] ?? 'kopi' }}
                                    </span>

                                    <h5 class="card-title">{{ $item['name'] }}</h5>

                                    @if(isset($item['description']) && $item['description'])
                                    <p class="card-text small text-muted">{{ Str::limit($item['description'], 60) }}</p>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <h5 class="text-primary mb-0">
                                            Rp {{ number_format((int)($item['price'] ?? 0), 0, ',', '.') }}
                                        </h5>
                                        <small class="text-muted">
                                            <i class="bi bi-clock"></i>
                                            {{ isset($item['created_at']) ? \Carbon\Carbon::parse($item['created_at'])->format('d M Y') : 'N/A' }}
                                        </small>
                                    </div>
                                </div>

                                <div class="card-footer bg-light border-0">
                                    <div class="btn-group w-100" role="group">
                                        <button class="btn btn-sm btn-outline-primary edit-kopi-btn"
                                                data-id="{{ $item['id'] ?? $item['id'] ?? '' }}"
                                                data-name="{{ $item['name'] ?? '' }}"
                                                data-description="{{ $item['description'] ?? '' }}"
                                                data-price="{{ $item['price'] ?? 0 }}"
                                                data-image="{{ $item['image'] ?? '' }}"
                                                data-product-type="kopi">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-kopi-btn"
                                                data-id="{{ $item['id'] ?? $item['id'] ?? '' }}"
                                                data-name="{{ $item['name'] ?? '' }}"
                                                data-product-type="kopi">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Tidak ada data kopi tersedia.
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- NonKopi Tab --}}
            <div class="tab-pane fade" id="nonkopi" role="tabpanel">
                <div class="row g-4">
                    @if(isset($data['nonkopi']['data']) && is_array($data['nonkopi']['data']) && count($data['nonkopi']['data']) > 0)
                        @foreach($data['nonkopi']['data'] as $item)
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="card h-100 coffee-card">
                                @if(isset($item['image']) && $item['image'])
                                <img src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : 'https://via.placeholder.com/300x200?text=' . urlencode($item['name']) }}"
                                     class="card-img-top"
                                     alt="{{ $item['name'] }}"
                                     style="height: 200px; object-fit: cover;"
                                     onerror="this.src='https://via.placeholder.com/300x200?text={{ urlencode($item['name']) }}'">
                                @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-cup-straw" style="font-size: 3rem; color: #6B8E23;"></i>
                                </div>
                                @endif

                                <div class="card-body">
                                    <span class="badge bg-info text-dark mb-2">
                                        <i class="bi bi-tag-fill"></i> {{ $item['category'] ?? 'nonkopi' }}
                                    </span>

                                    <h5 class="card-title">{{ $item['name'] }}</h5>

                                    @if(isset($item['description']) && $item['description'])
                                    <p class="card-text small text-muted">{{ Str::limit($item['description'], 60) }}</p>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <h5 class="text-primary mb-0">
                                            Rp {{ number_format((int)($item['price'] ?? 0), 0, ',', '.') }}
                                        </h5>
                                        <small class="text-muted">
                                            <i class="bi bi-clock"></i>
                                            {{ isset($item['created_at']) ? \Carbon\Carbon::parse($item['created_at'])->format('d M Y') : 'N/A' }}
                                        </small>
                                    </div>
                                </div>

                                <div class="card-footer bg-light border-0">
                                    <div class="btn-group w-100" role="group">
                                        <button class="btn btn-sm btn-outline-primary edit-nonkopi-btn"
                                                data-id="{{ $item['id'] ?? $item['id'] ?? '' }}"
                                                data-name="{{ $item['name'] ?? '' }}"
                                                data-description="{{ $item['description'] ?? '' }}"
                                                data-price="{{ $item['price'] ?? 0 }}"
                                                data-image="{{ $item['image'] ?? '' }}"
                                                data-product-type="nonkopi">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-nonkopi-btn"
                                                data-id="{{ $item['id'] ?? $item['id'] ?? '' }}"
                                                data-name="{{ $item['name'] ?? '' }}"
                                                data-product-type="nonkopi">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Tidak ada data nonkopi tersedia.
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Summary Info --}}
        <div class="mt-4 p-3 bg-white rounded shadow-sm">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0 text-muted">
                        <i class="bi bi-info-circle"></i>
                        Total: {{ count($data['kopi']['data'] ?? []) }} Kopi, {{ count($data['nonkopi']['data'] ?? []) }} NonKopi
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-muted">
                        Data dari: {{ $config['base_url'] }}
                    </small>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-3" style="font-size: 2rem;"></i>
            <div>
                <h5 class="alert-heading">API Tidak Tersedia</h5>
                <p class="mb-0">{{ $error }}</p>
                <small class="text-muted">Base URL: {{ $config['base_url'] }}</small>
            </div>
        </div>
    @endif
</div>

<!-- Create Product Modal -->
<div class="modal fade" id="createProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle"></i> Add New Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="createProductForm">
                <div class="modal-body">
                    <input type="hidden" name="product_type" id="createProductType">

                    <div class="mb-3">
                        <label class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price (Rp) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="price" required>
                    </div>

                    <div class="mb-3" id="imageField">
                        <label class="form-label">Image URL</label>
                        <input type="url" class="form-control" name="image" placeholder="https://example.com/image.jpg">
                        <div class="form-text">Leave empty for no image</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">
                    <i class="bi bi-pencil"></i> Edit Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editProductForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <input type="hidden" name="product_type" id="editProductType">

                    <div class="mb-3">
                        <label class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="editName" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="editDescription" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price (Rp) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="price" id="editPrice" required>
                    </div>

                    <div class="mb-3" id="editImageField">
                        <label class="form-label">Image URL</label>
                        <input type="url" class="form-control" name="image" id="editImage" placeholder="https://example.com/image.jpg">
                        <div class="form-text">Leave empty for no image</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle"></i> Confirm Delete
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this product?</p>
                <div class="alert alert-warning">
                    <strong>Product:</strong> <span id="deleteProductName"></span><br>
                    <strong>ID:</strong> <span id="deleteProductId"></span>
                </div>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteProductForm" style="display: inline;">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Delete Product
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.coffee-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
}

.coffee-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.nav-tabs .nav-link {
    color: #6c757d;
    border: none;
    border-bottom: 3px solid transparent;
    padding: 0.75rem 1.5rem;
}

.nav-tabs .nav-link:hover {
    border-bottom-color: #dee2e6;
}

.nav-tabs .nav-link.active {
    color: #0d6efd;
    background: none;
    border-bottom-color: #0d6efd;
    font-weight: 500;
}

.card-footer {
    padding: 0.75rem;
}
</style>

<script>
// Global variables
let deleteProductId = null;
let deleteProductType = null;

// Notification System
function showNotification(message, type = 'info') {
    const alertClass = type === 'success' ? 'alert-success' :
                      type === 'error' ? 'alert-danger' :
                      type === 'warning' ? 'alert-warning' : 'alert-info';

    const icon = type === 'success' ? 'check-circle-fill' :
                type === 'error' ? 'exclamation-triangle-fill' :
                type === 'warning' ? 'exclamation-triangle-fill' : 'info-circle-fill';

    const notification = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <i class="bi bi-${icon} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

    document.getElementById('notificationArea').innerHTML = notification;

    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
}

// Form validation
function validateForm(formData) {
    const errors = [];

    if (!formData.get('name')) {
        errors.push('Product Name is required');
    }

    if (!formData.get('price')) {
        errors.push('Price is required');
    } else {
        // Clean price format
        const price = formData.get('price').replace(/[.,]/g, '');
        if (isNaN(price) || price <= 0) {
            errors.push('Price must be a valid positive number');
        }
    }

    return errors;
}

// Show Create Modal
function showCreateModal(productType) {
    document.getElementById('createProductType').value = productType;
    document.getElementById('createProductForm').reset();

    // Show/hide image field based on product type
    const imageField = document.getElementById('imageField');
    if (productType === 'kopi') {
        imageField.style.display = 'block';
    } else {
        imageField.style.display = 'none';
    }

    new bootstrap.Modal(document.getElementById('createProductModal')).show();
}

// Show Edit Modal
function showEditModal(id, name, description, price, image, productType) {
    document.getElementById('editId').value = id;
    document.getElementById('editProductType').value = productType;
    document.getElementById('editName').value = name;
    document.getElementById('editDescription').value = description || '';
    document.getElementById('editPrice').value = price;
    document.getElementById('editImage').value = image || '';

    // Show/hide image field based on product type
    const editImageField = document.getElementById('editImageField');
    if (productType === 'kopi') {
        editImageField.style.display = 'block';
    } else {
        editImageField.style.display = 'none';
    }

    new bootstrap.Modal(document.getElementById('editProductModal')).show();
}

// Show Delete Modal
function showDeleteModal(id, name, productType) {
    deleteProductId = id;
    deleteProductType = productType;
    document.getElementById('deleteProductName').textContent = name;
    document.getElementById('deleteProductId').textContent = id;
    new bootstrap.Modal(document.getElementById('deleteConfirmModal')).show();
}

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize product buttons
    initializeProductButtons();

    // Initialize after content loads
    setTimeout(() => {
        initializeProductButtons();
    }, 1000);
});

function initializeProductButtons() {
    // Edit Kopi buttons
    const editKopiBtns = document.querySelectorAll('.edit-kopi-btn');
    editKopiBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            showEditModal(
                this.dataset.id,
                this.dataset.name,
                this.dataset.description,
                this.dataset.price,
                this.dataset.image,
                this.dataset.productType
            );
        });
    });

    // Edit NonKopi buttons
    const editNonKopiBtns = document.querySelectorAll('.edit-nonkopi-btn');
    editNonKopiBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            showEditModal(
                this.dataset.id,
                this.dataset.name,
                this.dataset.description,
                this.dataset.price,
                this.dataset.image,
                this.dataset.productType
            );
        });
    });

    // Delete Kopi buttons
    const deleteKopiBtns = document.querySelectorAll('.delete-kopi-btn');
    deleteKopiBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            showDeleteModal(
                this.dataset.id,
                this.dataset.name,
                this.dataset.productType
            );
        });
    });

    // Delete NonKopi buttons
    const deleteNonKopiBtns = document.querySelectorAll('.delete-nonkopi-btn');
    deleteNonKopiBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            showDeleteModal(
                this.dataset.id,
                this.dataset.name,
                this.dataset.productType
            );
        });
    });
}

// Create Product
document.getElementById('createProductForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const errors = validateForm(formData);

    if (errors.length > 0) {
        showNotification(errors.join(', '), 'error');
        return;
    }

    // Convert price to number
    const price = formData.get('price').replace(/[.,]/g, '');
    formData.set('price', parseInt(price));

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Adding...';
    submitBtn.disabled = true;

    fetch('{{ route("api.product.store", $kelompok_id) }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showNotification('Product added successfully!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('createProductModal')).hide();
            this.reset();
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showNotification(data.error || 'Failed to add product', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while adding product', 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Update Product
document.getElementById('editProductForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const productId = formData.get('id');

    if (!productId) {
        showNotification('No product selected for editing', 'error');
        return;
    }

    const errors = validateForm(formData);

    if (errors.length > 0) {
        showNotification(errors.join(', '), 'error');
        return;
    }

    // Convert price to number
    const price = formData.get('price').replace(/[.,]/g, '');
    formData.set('price', parseInt(price));

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Updating...';
    submitBtn.disabled = true;

    fetch('{{ route("api.product.update", ["kelompok" => $kelompok_id, "productId" => "PRODUCT_ID"]) }}'.replace('PRODUCT_ID', productId), {
        method: 'PUT',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showNotification('Product updated successfully!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('editProductModal')).hide();
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showNotification(data.error || 'Failed to update product', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while updating product', 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Delete Product
document.getElementById('deleteProductForm').addEventListener('submit', function(e) {
    e.preventDefault();

    if (!deleteProductId) {
        showNotification('No product selected for deletion', 'error');
        return;
    }

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';
    submitBtn.disabled = true;

    const formData = new FormData();
    formData.append('product_type', deleteProductType);

    fetch('{{ route("api.product.destroy", ["kelompok" => $kelompok_id, "productId" => "PRODUCT_ID"]) }}'.replace('PRODUCT_ID', deleteProductId), {
        method: 'DELETE',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showNotification('Product deleted successfully!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal')).hide();
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showNotification(data.error || 'Failed to delete product', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while deleting product', 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        deleteProductId = null;
        deleteProductType = null;
    });
});

// Price formatting on input
document.querySelectorAll('input[name="price"]').forEach(input => {
    input.addEventListener('input', function() {
        let value = this.value.replace(/[^\d]/g, '');
        if (value) {
            value = parseInt(value).toLocaleString('id-ID');
        }
        this.value = value;
    });
});
</script>
@endsection