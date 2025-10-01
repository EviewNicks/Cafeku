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

    @if($status === 'online' && $data)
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
@endsection
