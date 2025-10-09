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

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($status === 'online' && $data)
        <div class="row mb-4">
            <div class="col-md-4">
                <form method="GET" action="{{ route('api.show', $kelompok_id) }}" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ $params['search'] ?? '' }}">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(isset($params['search']))
                    <a href="{{ route('api.show', $kelompok_id) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                    @endif
                </form>
            </div>
            <div class="col-md-4">
                <select id="categoryFilter" class="form-select">
                    <option value="">All Categories</option>
                </select>
            </div>
            <div class="col-md-4 text-end">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class="bi bi-plus-circle"></i> Add Product
                </button>
            </div>
        </div>

        <div class="row g-4">
            @foreach($data['products'] as $product)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 product-card">
                    <img src="{{ $product['imageUrl'] }}"
                         class="card-img-top"
                         alt="{{ $product['name'] }}"
                         style="height: 250px; object-fit: cover;"
                         onerror="this.src='https://via.placeholder.com/300x250?text=No+Image'">

                    <div class="card-body">
                        <span class="badge mb-2" style="background-color: {{ $product['category']['color'] }}">
                            {{ $product['category']['name'] }}
                        </span>

                        <h5 class="card-title">{{ $product['name'] }}</h5>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-tag-fill"></i> {{ $product['code'] }}
                        </p>

                        @if($product['description'])
                        <p class="card-text small text-muted">{{ Str::limit($product['description'], 80) }}</p>
                        @endif

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <h5 class="text-primary mb-0">
                                    Rp {{ number_format($product['currentPrice'], 0, ',', '.') }}
                                </h5>
                                <small class="text-muted">Modal: Rp {{ number_format($product['modalAwal'], 0, ',', '.') }}</small>
                            </div>

                            <span class="badge bg-{{ $product['status'] === 'AVAILABLE' ? 'success' : 'secondary' }}">
                                {{ $product['status'] }}
                            </span>
                        </div>

                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="bi bi-box-seam"></i>
                                Stock: {{ collect($product['sizes'])->sum('quantity') }} pcs
                            </small>
                        </div>

                        @if(count($product['sizes']) > 0)
                        <div class="mt-2">
                            <small class="text-muted">Sizes: </small>
                            @foreach($product['sizes'] as $size)
                            <span class="badge bg-light text-dark">{{ $size['size'] }} ({{ $size['quantity'] }})</span>
                            @endforeach
                        </div>
                        @endif

                        <div class="mt-3 d-flex gap-1">
                            <a href="{{ route('api.detail', [$kelompok_id, $product['id']]) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <button onclick="editProduct({{ json_encode($product) }})" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button onclick="deleteProduct('{{ $product['id'] }}', '{{ $product['name'] }}')" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if(isset($data['pagination']))
        <div class="mt-4 p-3 bg-white rounded shadow-sm">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-muted">
                        <i class="bi bi-info-circle"></i>
                        Showing {{ count($data['products']) }} of {{ $data['pagination']['total'] }} products
                        (Page {{ $data['pagination']['page'] }} of {{ $data['pagination']['totalPages'] }})
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <div class="btn-group">
                        @php
                            $prevPage = max(1, $data['pagination']['page'] - 1);
                            $nextPage = min($data['pagination']['totalPages'], $data['pagination']['page'] + 1);
                            $queryParams = array_merge($params, ['page' => $prevPage]);
                        @endphp
                        <a href="{{ route('api.show', array_merge([$kelompok_id], $queryParams)) }}"
                           class="btn btn-outline-secondary {{ $data['pagination']['page'] == 1 ? 'disabled' : '' }}">
                            <i class="bi bi-chevron-left"></i> Previous
                        </a>
                        @php $queryParams['page'] = $nextPage; @endphp
                        <a href="{{ route('api.show', array_merge([$kelompok_id], $queryParams)) }}"
                           class="btn btn-outline-secondary {{ $data['pagination']['page'] == $data['pagination']['totalPages'] ? 'disabled' : '' }}">
                            Next <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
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

<style>
.product-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
</style>

<!-- Create Product Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('api.product.store', $kelompok_id) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Code</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Modal Awal</label>
                            <input type="number" name="modalAwal" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Current Price</label>
                            <input type="number" name="currentPrice" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="categoryId" id="createCategory" class="form-select" required>
                            <option value="">Select Category</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sizes (JSON)</label>
                        <textarea name="sizes" class="form-control" rows="3" placeholder='[{"ageCategory":"ADULT","size":"M","quantity":5}]'></textarea>
                        <small class="text-muted">Format JSON array</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Create Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editId">
                    <div class="mb-3">
                        <label class="form-label">Code</label>
                        <input type="text" name="code" id="editCode" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="editDescription" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Modal Awal</label>
                            <input type="number" name="modalAwal" id="editModalAwal" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Current Price</label>
                            <input type="number" name="currentPrice" id="editCurrentPrice" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="categoryId" id="editCategory" class="form-select" required>
                            <option value="">Select Category</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Load categories on page load
document.addEventListener('DOMContentLoaded', function() {
    fetch('{{ route('api.categories', $kelompok_id) }}')
        .then(r => r.json())
        .then(data => {
            if(data.status === 'online' && data.data.categories) {
                const options = data.data.categories.map(cat =>
                    `<option value="${cat.id}">${cat.name}</option>`
                ).join('');
                document.getElementById('categoryFilter').innerHTML += options;
                document.getElementById('createCategory').innerHTML += options;
                document.getElementById('editCategory').innerHTML += options;
            }
        });
});

// Category filter
document.getElementById('categoryFilter').addEventListener('change', function() {
    const categoryId = this.value;
    const url = new URL(window.location.href);
    if(categoryId) {
        url.searchParams.set('categoryId', categoryId);
    } else {
        url.searchParams.delete('categoryId');
    }
    window.location.href = url.toString();
});

// Edit product
function editProduct(product) {
    document.getElementById('editId').value = product.id;
    document.getElementById('editCode').value = product.code;
    document.getElementById('editName').value = product.name;
    document.getElementById('editDescription').value = product.description || '';
    document.getElementById('editModalAwal').value = product.modalAwal;
    document.getElementById('editCurrentPrice').value = product.currentPrice;
    document.getElementById('editCategory').value = product.category.id || '';
    document.getElementById('editForm').action = '{{ route('api.product.update', [$kelompok_id, '__ID__']) }}'.replace('__ID__', product.id);
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

// Delete product
function deleteProduct(id, name) {
    if(confirm(`Are you sure you want to delete "${name}"?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('api.product.destroy', [$kelompok_id, '__ID__']) }}'.replace('__ID__', id);
        form.innerHTML = '@csrf @method("DELETE")';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
