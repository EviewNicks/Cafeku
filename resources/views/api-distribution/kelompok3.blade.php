@extends('layouts.api-layout')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">{{ $config['name'] }}</h2>
            <p class="text-muted mb-0">{{ $config['description'] }}</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            @if(isset($response_time) && $response_time > 0)
            <small class="text-muted">Response: {{ number_format($response_time * 1000, 0) }}ms</small>
            @endif

            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#createProductModal">
                <i class="bi bi-plus-circle"></i> Add Product
            </button>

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
        @php
            // Data should now be properly extracted by the service
            $products = [];

            if (is_array($data)) {
                // Validate each product item
                $validProducts = [];
                foreach ($data as $index => $product) {
                    if (is_array($product) && isset($product['product_id'])) {
                        $validProducts[] = $product;
                    }
                }
                $products = $validProducts;
            }
        @endphp

        @if(!empty($products))
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 gadget-card">
                    @php
                        $imageUrl = $product['product_img1'] ?? '';
                        if (!str_starts_with($imageUrl, 'http')) {
                            $imageUrl = 'https://via.placeholder.com/300x250?text=Gadget+Image';
                        }
                    @endphp

                    <img src="{{ $imageUrl }}"
                         class="card-img-top"
                         alt="{{ $product['product_title'] }}"
                         style="height: 250px; object-fit: cover;"
                         onerror="this.src='https://via.placeholder.com/300x250?text=Gadget'">

                    <div class="card-body">
                        @php
                            $category = 'Gadget';
                            $title = strtolower($product['product_title']);
                            if (str_contains($title, 'laptop')) $category = 'Laptop';
                            elseif (str_contains($title, 'tablet')) $category = 'Tablet';
                            elseif (str_contains($title, 'phone') || str_contains($title, 'smartphone')) $category = 'Smartphone';
                            elseif (str_contains($title, 'printer')) $category = 'Printer';
                            elseif (str_contains($title, 'monitor')) $category = 'Monitor';
                            elseif (str_contains($title, 'power')) $category = 'Accessories';
                        @endphp

                        <span class="badge mb-2" style="background-color: {{ $config['color'] }}">
                            {{ $category }}
                        </span>

                        <h5 class="card-title">{{ Str::limit($product['product_title'], 60) }}</h5>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-hash"></i> ID: {{ $product['product_id'] }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <h5 class="text-success mb-0">
                                    Rp {{ number_format((int)$product['product_price'], 0, ',', '.') }}
                                </h5>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light border-0">
                        <div class="btn-group w-100" role="group">
                            <button class="btn btn-sm btn-outline-primary edit-product-btn"
                                    data-product-id="{{ $product['product_id'] }}"
                                    data-product-title="{{ $product['product_title'] }}"
                                    data-product-price="{{ $product['product_price'] }}"
                                    data-product-img="{{ $product['product_img1'] ?? '' }}">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-outline-danger delete-product-btn"
                                    data-product-id="{{ $product['product_id'] }}"
                                    data-product-title="{{ $product['product_title'] }}">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- No products found -->
        <div class="alert alert-warning">
            <h5><i class="bi bi-exclamation-triangle"></i> Data Tidak Tersedia</h5>
            <p class="mb-0">Tidak ada produk yang ditemukan dari API.</p>
        </div>
        @endif

        <div class="mt-4 p-3 bg-white rounded shadow-sm">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-muted">
                        <i class="bi bi-info-circle"></i>
                        Showing {{ count($products) }} products from GadgetHouse
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <small class="text-muted">
                        <i class="bi bi-shield-check"></i> Authenticated with Bearer Token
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
                <small class="text-muted">Endpoint: {{ $config['base_url'] }}{{ $config['endpoints']['list'] }}</small>
            </div>
        </div>
    @endif
</div>

<!-- Create Product Modal -->
<div class="modal fade" id="createProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle"></i> Add New Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="createProductForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Product ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="product_id" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Price (Rp) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="product_price" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="product_title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="url" class="form-control" name="product_img1" placeholder="https://example.com/image.jpg">
                        <div class="form-text">Leave empty for placeholder image</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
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
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-pencil"></i> Edit Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editProductForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Product ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="product_id" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Price (Rp) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="product_price" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="product_title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="url" class="form-control" name="product_img1" placeholder="https://example.com/image.jpg">
                        <div class="form-text">Leave empty for placeholder image</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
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
.gadget-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
}

.gadget-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.gadget-card .card-footer {
    padding: 0.75rem;
}
</style>

<script>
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

    if (!formData.get('product_id')) {
        errors.push('Product ID is required');
    }

    if (!formData.get('product_title')) {
        errors.push('Product Title is required');
    }

    if (!formData.get('product_price')) {
        errors.push('Price is required');
    } else {
        // Clean price format
        const price = formData.get('product_price').replace(/[.,]/g, '');
        if (isNaN(price) || price <= 0) {
            errors.push('Price must be a valid positive number');
        }
    }

    return errors;
}

// Initialize product buttons (call this after DOM is ready and data is loaded)
function initializeProductButtons() {
    console.log('Initializing product buttons...');

    // Edit Product - Fill form with product data
    const editButtons = document.querySelectorAll('.edit-product-btn');
    console.log('Found edit buttons:', editButtons.length);

    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            console.log('Edit button clicked');
            const productId = this.dataset.productId;
            const productTitle = this.dataset.productTitle;
            const productPrice = this.dataset.productPrice;
            const productImg = this.dataset.productImg;

            document.querySelector('#editProductForm input[name="product_id"]').value = productId;
            document.querySelector('#editProductForm input[name="product_title"]').value = productTitle;
            document.querySelector('#editProductForm input[name="product_price"]').value = productPrice;
            document.querySelector('#editProductForm input[name="product_img1"]').value = productImg;

            // Store original product ID for form submission
            document.getElementById('editProductForm').dataset.originalProductId = productId;
        });
    });

    // Delete Product - Show confirmation
    const deleteButtons = document.querySelectorAll('.delete-product-btn');
    console.log('Found delete buttons:', deleteButtons.length);

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            console.log('Delete button clicked');
            deleteProductId = this.dataset.productId;
            document.getElementById('deleteProductName').textContent = this.dataset.productTitle;
            document.getElementById('deleteProductId').textContent = deleteProductId;
        });
    });

    if (editButtons.length === 0 && deleteButtons.length === 0) {
        console.warn('No product buttons found in DOM');
        showNotification('Product buttons may not be available. Try refreshing the page.', 'warning');
    }
}

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded');

    // Initialize buttons immediately
    initializeProductButtons();

    // Also initialize after a short delay to handle async loaded content
    setTimeout(() => {
        console.log('Retrying button initialization...');
        initializeProductButtons();
    }, 1000);
});

// Create Product
document.getElementById('createProductForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const errors = validateForm(formData);

    if (errors.length > 0) {
        showNotification(errors.join(', '), 'error');
        return;
    }

    // Convert price format
    const price = formData.get('product_price').replace(/[.,]/g, '');
    formData.set('product_price', parseInt(price));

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
    const originalProductId = this.dataset.originalProductId;

    if (!originalProductId) {
        showNotification('No product selected for editing', 'error');
        return;
    }

    const errors = validateForm(formData);

    if (errors.length > 0) {
        showNotification(errors.join(', '), 'error');
        return;
    }

    // Convert price format
    const price = formData.get('product_price').replace(/[.,]/g, '');
    formData.set('product_price', parseInt(price));

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Updating...';
    submitBtn.disabled = true;

    fetch('{{ route("api.product.update", ["kelompok" => $kelompok_id, "productId" => "PRODUCT_ID"]) }}'.replace('PRODUCT_ID', originalProductId), {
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

// Delete Product - Confirm deletion
let deleteProductId = null;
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
    formData.append('product_id', deleteProductId);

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
    });
});

// Price formatting on input
document.querySelectorAll('input[name="product_price"]').forEach(input => {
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
