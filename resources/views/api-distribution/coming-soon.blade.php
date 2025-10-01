@extends('layouts.api-layout')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">{{ $config['name'] }}</h2>
            <p class="text-muted mb-0">{{ $config['description'] }}</p>
        </div>
        <span class="badge bg-warning px-3 py-2">
            <i class="bi bi-hourglass-split"></i> COMING SOON
        </span>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="bi {{ $config['icon'] }}" style="font-size: 5rem; color: {{ $config['color'] }}"></i>
                    </div>

                    <h3 class="mb-3">API Belum Tersedia</h3>
                    <p class="text-muted mb-4">
                        API dari kelompok ini sedang dalam tahap pengembangan atau belum di-deploy.
                        Silakan kembali lagi nanti untuk melihat data dari kelompok ini.
                    </p>

                    <div class="alert alert-info d-flex align-items-start text-start">
                        <i class="bi bi-info-circle-fill me-3 mt-1" style="font-size: 1.5rem;"></i>
                        <div>
                            <h6 class="mb-2">Informasi untuk Developer</h6>
                            <p class="mb-2">Untuk mengaktifkan API kelompok ini, perlu dilakukan:</p>
                            <ol class="mb-0 ps-3">
                                <li>Deploy API kelompok ke server atau Netlify</li>
                                <li>Update konfigurasi di <code>config/api_kelompok.php</code></li>
                                <li>Ubah <code>status</code> dari <code>'pending'</code> menjadi <code>'active'</code></li>
                                <li>Update <code>base_url</code> dengan URL production</li>
                                <li>Tambahkan endpoint details di <code>endpoints</code> array</li>
                            </ol>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('api.index') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-left-circle"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <h5 class="mb-3">Contoh Konfigurasi</h5>
                <div class="card bg-dark text-light">
                    <div class="card-body">
                        <pre class="mb-0"><code>{{ $kelompok_id }} => [
    'name' => 'Kelompok {{ $kelompok_id }} - [Nama Domain]',
    'description' => 'Deskripsi API kelompok {{ $kelompok_id }}',
    'base_url' => 'https://your-api-url.netlify.app',
    'endpoints' => [
        'list' => '/api/data',
        'detail' => '/api/data/{id}'
    ],
    'icon' => '{{ $config['icon'] }}',
    'color' => '{{ $config['color'] }}',
    'type' => 'generic',
    'status' => 'active'  // Ubah dari 'pending' ke 'active'
]</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
