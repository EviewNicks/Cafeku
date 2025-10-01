<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Cafeku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4');
            background-size: cover;
            color: #fff;
            padding: 20px;
        }
        .container {
            background: rgba(0, 0, 0, 0.8);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }
        .table thead th {
            background-color: #e3b873;
            color: #000;
        }
        .btn-custom {
            background-color: #e3b873;
            color: #000;
        }
        .btn-custom:hover {
            background-color: #d2a566;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">Daftar Pesanan</h1>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="table-responsive">
            <table class="table table-hover table-dark">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanan as $pesanan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pesanan->nama }}</td>
                            <td>{{ $pesanan->created_at->format('d-m-Y H:i') }}</td>
                            <td>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $pesanan->status == 'selesai' ? 'bg-success' : 'bg-warning' }}">
                                    {{ ucfirst($pesanan->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pesanan.show', $pesanan->id) }}" class="btn btn-sm btn-info">Detail</a>
                                <a href="{{ route('pesanan.edit', $pesanan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('pesanan.destroy', $pesanan->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pesanan ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada pesanan yang tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-custom mt-3">Kembali ke Dashboard</a>
    </div>
</body>
</html>
