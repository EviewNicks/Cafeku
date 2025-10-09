@extends('layouts.api-layout')

@section('content')
<div class="container-fluid p-4">
    <div class="mb-4">
        <a href="{{ route('api.show', $kelompok_id) }}" class="btn btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Back to Products
        </a>
    </div>

    <div class="row">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-4">
                <img src="{{ $product['imageUrl'] }}"
                     class="card-img-top"
                     alt="{{ $product['name'] }}"
                     style="height: 500px; object-fit: cover;"
                     onerror="this.src='https://via.placeholder.com/500x500?text=No+Image'">
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge mb-2" style="background-color: {{ $product['category']['color'] }}; font-size: 0.9rem;">
                                {{ $product['category']['name'] }}
                            </span>
                            <h2 class="mb-2">{{ $product['name'] }}</h2>
                            <p class="text-muted">
                                <i class="bi bi-tag-fill"></i> Code: {{ $product['code'] }}
                            </p>
                        </div>
                        <span class="badge bg-{{ $product['status'] === 'AVAILABLE' ? 'success' : 'secondary' }} px-3 py-2">
                            {{ $product['status'] }}
                        </span>
                    </div>

                    @if($product['description'])
                    <div class="mb-4">
                        <h5>Deskripsi</h5>
                        <p class="text-muted">{{ $product['description'] }}</p>
                    </div>
                    @endif

                    <div class="mb-4">
                        <h5 class="mb-3">Harga</h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">Harga Rental</small>
                                    <h4 class="text-primary mb-0">Rp {{ number_format($product['currentPrice'], 0, ',', '.') }}</h4>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">Modal Awal</small>
                                    <h5 class="mb-0">Rp {{ number_format($product['modalAwal'], 0, ',', '.') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(isset($product['color']))
                    <div class="mb-4">
                        <h5 class="mb-2">Warna</h5>
                        <div class="d-flex align-items-center">
                            <div style="width: 30px; height: 30px; background-color: {{ $product['color']['hexCode'] }}; border-radius: 5px; border: 1px solid #ddd;" class="me-2"></div>
                            <span>{{ $product['color']['name'] }}</span>
                        </div>
                    </div>
                    @endif

                    @if(count($product['sizes']) > 0)
                    <div class="mb-4">
                        <h5 class="mb-3">Ketersediaan Size</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Size</th>
                                        <th>Kategori Usia</th>
                                        <th>Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($product['sizes'] as $size)
                                    <tr>
                                        <td><strong>{{ $size['size'] }}</strong></td>
                                        <td>{{ $size['ageCategory'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $size['quantity'] > 0 ? 'success' : 'danger' }}">
                                                {{ $size['quantity'] }} pcs
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-box-seam"></i> Total Stock:
                            <strong>{{ collect($product['sizes'])->sum('quantity') }} pcs</strong>
                        </p>
                    </div>
                    @endif

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        Data ini diambil dari <strong>{{ $config['name'] }}</strong> melalui public API
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
