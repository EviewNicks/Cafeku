@extends('layouts.api-layout')

@section('content')
<div class="container-fluid p-4">
    <div class="mb-4">
        <h2 class="mb-2">API Distribution Dashboard</h2>
        <p class="text-muted">Integrasi 10 API dari kelompok mahasiswa Sistem Komputasi</p>
    </div>

    <div class="row g-4">
        @foreach($kelompokList as $kelompok)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm hover-card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box" style="background-color: {{ $kelompok['color'] }}20;">
                            <i class="bi {{ $kelompok['icon'] }}" style="color: {{ $kelompok['color'] }}; font-size: 2rem;"></i>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <h5 class="card-title mb-1">Kelompok {{ $kelompok['id'] }}</h5>
                            <span class="badge bg-{{ $kelompok['status'] === 'online' ? 'success' : ($kelompok['status'] === 'pending' ? 'warning' : 'danger') }}">
                                {{ strtoupper($kelompok['status']) }}
                            </span>
                        </div>
                    </div>

                    <h6 class="mb-2">{{ $kelompok['name'] }}</h6>
                    <p class="text-muted small mb-3">{{ $kelompok['description'] }}</p>

                    <div class="d-grid">
                        <a href="{{ route('api.show', $kelompok['id']) }}" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-right-circle"></i> Lihat Data
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
.icon-box {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
}

.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
</style>
@endsection
