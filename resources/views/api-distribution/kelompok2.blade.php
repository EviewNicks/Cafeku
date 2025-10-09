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
            @if(isset($data['data']) && count($data['data']) > 0)
                @foreach($data['data'] as $booking)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 booking-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-primary mb-2">
                                        <i class="bi bi-{{ $booking['type'] === 'flight' ? 'airplane-fill' : ($booking['type'] === 'hotel' ? 'building-fill' : 'map-fill') }}"></i>
                                        {{ ucfirst($booking['type']) }}
                                    </span>
                                    <h5 class="card-title mb-0">{{ $booking['name'] }}</h5>
                                </div>
                                <span class="badge bg-light text-dark">ID: {{ $booking['id'] }}</span>
                            </div>

                            <div class="mb-3">
                                <p class="mb-2">
                                    <i class="bi bi-geo-alt-fill text-primary"></i>
                                    <strong>Destination:</strong> {{ $booking['destination'] }}
                                </p>
                                <p class="mb-0">
                                    <i class="bi bi-calendar-event text-success"></i>
                                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($booking['date'])->format('d M Y') }}
                                </p>
                            </div>

                            <div class="d-flex gap-1">
                                <a href="#" class="btn btn-sm btn-outline-primary flex-grow-1">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <button class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No bookings found.
                    </div>
                </div>
            @endif
        </div>

        @if(isset($data['data']))
        <div class="mt-4 p-3 bg-white rounded shadow-sm">
            <p class="mb-0 text-muted">
                <i class="bi bi-info-circle"></i>
                Showing {{ count($data['data']) }} bookings
            </p>
        </div>
        @endif
    @else
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-3" style="font-size: 2rem;"></i>
            <div>
                <h5 class="alert-heading">API Tidak Tersedia</h5>
                <p class="mb-0">{{ $error ?? 'API endpoint tidak dapat diakses' }}</p>
                <small class="text-muted">Endpoint: {{ $config['base_url'] }}{{ $config['endpoints']['list'] }}</small>
            </div>
        </div>
    @endif
</div>

<style>
.booking-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
}

.booking-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
</style>
@endsection
