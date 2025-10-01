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
        {{-- Tabs Navigation --}}
        <ul class="nav nav-tabs mb-4" id="foodTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="makanan-tab" data-bs-toggle="tab" data-bs-target="#makanan" type="button" role="tab">
                    <i class="bi bi-egg-fried"></i> Makanan
                    @if(isset($data['makanan']))
                    <span class="badge bg-primary ms-2">{{ count($data['makanan']) }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="minuman-tab" data-bs-toggle="tab" data-bs-target="#minuman" type="button" role="tab">
                    <i class="bi bi-cup-straw"></i> Minuman
                    @if(isset($data['minuman']))
                    <span class="badge bg-primary ms-2">{{ count($data['minuman']) }}</span>
                    @endif
                </button>
            </li>
        </ul>

        {{-- Tabs Content --}}
        <div class="tab-content" id="foodTabsContent">
            {{-- Makanan Tab --}}
            <div class="tab-pane fade show active" id="makanan" role="tabpanel">
                <div class="row g-4">
                    @if(isset($data['makanan']) && count($data['makanan']) > 0)
                        @foreach($data['makanan'] as $item)
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="card h-100 food-card">
                                @if($item['image'])
                                <img src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : $config['base_url'] . '/storage/' . $item['image'] }}"
                                     class="card-img-top"
                                     alt="{{ $item['name'] }}"
                                     style="height: 200px; object-fit: cover;"
                                     onerror="this.src='https://via.placeholder.com/300x200?text={{ urlencode($item['name']) }}'">
                                @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-egg-fried" style="font-size: 3rem; color: #ccc;"></i>
                                </div>
                                @endif

                                <div class="card-body">
                                    <span class="badge bg-warning text-dark mb-2">
                                        <i class="bi bi-tag-fill"></i> {{ $item['category'] }}
                                    </span>

                                    <h5 class="card-title">{{ $item['name'] }}</h5>

                                    @if($item['description'])
                                    <p class="card-text small text-muted">{{ Str::limit($item['description'], 60) }}</p>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <h5 class="text-primary mb-0">
                                            Rp {{ number_format((float)$item['price'], 0, ',', '.') }}
                                        </h5>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3"></i>
                                            {{ \Carbon\Carbon::parse($item['created_at'])->format('d M Y') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Tidak ada data makanan tersedia.
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Minuman Tab --}}
            <div class="tab-pane fade" id="minuman" role="tabpanel">
                <div class="row g-4">
                    @if(isset($data['minuman']) && count($data['minuman']) > 0)
                        @foreach($data['minuman'] as $item)
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="card h-100 food-card">
                                @if($item['image'])
                                <img src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : $config['base_url'] . '/storage/' . $item['image'] }}"
                                     class="card-img-top"
                                     alt="{{ $item['name'] }}"
                                     style="height: 200px; object-fit: cover;"
                                     onerror="this.src='https://via.placeholder.com/300x200?text={{ urlencode($item['name']) }}'">
                                @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-cup-straw" style="font-size: 3rem; color: #ccc;"></i>
                                </div>
                                @endif

                                <div class="card-body">
                                    <span class="badge bg-info text-dark mb-2">
                                        <i class="bi bi-tag-fill"></i> {{ $item['category'] }}
                                    </span>

                                    <h5 class="card-title">{{ $item['name'] }}</h5>

                                    @if($item['description'])
                                    <p class="card-text small text-muted">{{ Str::limit($item['description'], 60) }}</p>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <h5 class="text-primary mb-0">
                                            Rp {{ number_format((float)$item['price'], 0, ',', '.') }}
                                        </h5>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3"></i>
                                            {{ \Carbon\Carbon::parse($item['created_at'])->format('d M Y') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Tidak ada data minuman tersedia.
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
                        Total: {{ count($data['makanan'] ?? []) }} Makanan, {{ count($data['minuman'] ?? []) }} Minuman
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

<style>
.food-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
}

.food-card:hover {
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
</style>
@endsection
