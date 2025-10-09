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

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createReservasiModal">
                <i class="bi bi-plus-circle"></i> Tambah Reservasi
            </button>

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
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($status === 'online' && $data)
        <div class="row g-4">
            @php
                $reservasiList = is_array($data) ? $data : (isset($data['data']) ? $data['data'] : []);
            @endphp

            @if(count($reservasiList) > 0)
                @foreach($reservasiList as $reservasi)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 reservasi-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <i class="bi bi-person-circle text-primary"></i>
                                        {{ $reservasi['nama'] }}
                                    </h5>
                                    <small class="text-muted">ID: {{ $reservasi['id'] }}</small>
                                </div>
                                <span class="badge bg-primary">
                                    <i class="bi bi-people-fill"></i> {{ $reservasi['jumlah_orang'] }}
                                </span>
                            </div>

                            <div class="mb-3">
                                <p class="mb-2 small">
                                    <i class="bi bi-envelope text-secondary"></i>
                                    {{ $reservasi['email'] }}
                                </p>
                                <p class="mb-2 small">
                                    <i class="bi bi-telephone text-secondary"></i>
                                    {{ $reservasi['telepon'] }}
                                </p>
                                <p class="mb-2">
                                    <i class="bi bi-calendar-event text-success"></i>
                                    <strong>{{ \Carbon\Carbon::parse($reservasi['tanggal'])->format('d M Y') }}</strong>
                                </p>
                                <p class="mb-2">
                                    <i class="bi bi-clock text-warning"></i>
                                    <strong>{{ substr($reservasi['jam'], 0, 5) }}</strong>
                                </p>
                                @if(!empty($reservasi['catatan']))
                                <p class="mb-0 small text-muted">
                                    <i class="bi bi-chat-left-quote"></i>
                                    {{ $reservasi['catatan'] }}
                                </p>
                                @endif
                            </div>

                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-warning flex-grow-1 btn-edit-reservasi"
                                        data-id="{{ $reservasi['id'] }}"
                                        data-nama="{{ $reservasi['nama'] }}"
                                        data-email="{{ $reservasi['email'] }}"
                                        data-telepon="{{ $reservasi['telepon'] }}"
                                        data-tanggal="{{ $reservasi['tanggal'] }}"
                                        data-jam="{{ substr($reservasi['jam'], 0, 5) }}"
                                        data-jumlah="{{ $reservasi['jumlah_orang'] }}"
                                        data-catatan="{{ $reservasi['catatan'] ?? '' }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editReservasiModal">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-danger btn-delete-reservasi"
                                        data-id="{{ $reservasi['id'] }}"
                                        data-nama="{{ $reservasi['nama'] }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteReservasiModal">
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
                        <i class="bi bi-info-circle"></i> Belum ada reservasi.
                    </div>
                </div>
            @endif
        </div>

        @if(count($reservasiList) > 0)
        <div class="mt-4 p-3 bg-white rounded shadow-sm">
            <p class="mb-0 text-muted">
                <i class="bi bi-info-circle"></i>
                Menampilkan {{ count($reservasiList) }} reservasi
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

<!-- Create Reservasi Modal -->
<div class="modal fade" id="createReservasiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle"></i> Tambah Reservasi Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('api.product.store', $kelompok_id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telepon <span class="text-danger">*</span></label>
                        <input type="tel" name="telepon" class="form-control" pattern="^\+?[0-9]{10,15}$" required>
                        <small class="text-muted">Format: +628123456789 atau 081234567890</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control" required min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam <span class="text-danger">*</span></label>
                            <input type="time" name="jam" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Orang <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_orang" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Reservasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Reservasi Modal -->
<div class="modal fade" id="editReservasiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="bi bi-pencil"></i> Edit Reservasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editReservasiForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="edit-id" name="id">
                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" id="edit-nama" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" id="edit-email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telepon <span class="text-danger">*</span></label>
                        <input type="tel" id="edit-telepon" name="telepon" class="form-control" pattern="^\+?[0-9]{10,15}$" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" id="edit-tanggal" name="tanggal" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam <span class="text-danger">*</span></label>
                            <input type="time" id="edit-jam" name="jam" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Orang <span class="text-danger">*</span></label>
                        <input type="number" id="edit-jumlah" name="jumlah_orang" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea id="edit-catatan" name="catatan" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save"></i> Update Reservasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteReservasiModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle-fill"></i> Hapus Reservasi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus reservasi atas nama <strong id="delete-nama"></strong>?</p>
                <p class="text-muted mb-0">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteReservasiForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.reservasi-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
    border-left: 4px solid #8B5CF6;
}

.reservasi-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(139, 92, 246, 0.2);
}

.reservasi-card .card-title {
    color: #8B5CF6;
}

.badge.bg-primary {
    background-color: #8B5CF6 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Reservasi Modal
    document.querySelectorAll('.btn-edit-reservasi').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-nama').value = this.dataset.nama;
            document.getElementById('edit-email').value = this.dataset.email;
            document.getElementById('edit-telepon').value = this.dataset.telepon;
            document.getElementById('edit-tanggal').value = this.dataset.tanggal;
            document.getElementById('edit-jam').value = this.dataset.jam;
            document.getElementById('edit-jumlah').value = this.dataset.jumlah;
            document.getElementById('edit-catatan').value = this.dataset.catatan;

            // Set form action URL
            document.getElementById('editReservasiForm').action = `/api-distribution/{{ $kelompok_id }}/product/${id}`;
        });
    });

    // Delete Reservasi Modal
    document.querySelectorAll('.btn-delete-reservasi').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            document.getElementById('delete-nama').textContent = nama;

            // Set form action URL
            document.getElementById('deleteReservasiForm').action = `/api-distribution/{{ $kelompok_id }}/product/${id}`;
        });
    });
});
</script>
@endsection
