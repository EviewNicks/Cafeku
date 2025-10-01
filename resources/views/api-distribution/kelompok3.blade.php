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
        @php
            $products = $data['data'] ?? $data;
        @endphp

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
                        <button class="btn btn-sm btn-outline-primary w-100" disabled>
                            <i class="bi bi-info-circle"></i> Detail Coming Soon
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if(isset($data['status']))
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
@endsection
