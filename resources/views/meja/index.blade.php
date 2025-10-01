<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meja - Cafeku</title>

    <!-- Add Bootstrap Icons CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4');
            font-family: 'Arial', sans-serif;
        }

        /* Meja Header */
        .meja-header {
            margin-top: 30px;
            margin-bottom: 20px;
            color: #e3b873;
            text-align: center;
        }

        .meja-item {
            margin-bottom: 30px;
        }

        .meja-item .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .meja-item .card-img-top {
            border-radius: 15px 15px 0 0;
            height: 200px;
            object-fit: cover;
        }

        .meja-item .card-title {
            font-size: 1.5rem;
            color: #333;
        }

        .meja-item .price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #28a745;
        }

        /* Navbar Styling */
        .navbar {
            display: flex;
            justify-content: space-between;  /* Memisahkan logo dan menu */
            align-items: center;
            padding: 20px 40px;
            background: rgba(0, 0, 0, 0.8);
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #e3b873;
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-right: 10px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 40px;  /* Memberikan jarak antar link */
            flex-grow: 1;  /* Memungkinkan menu untuk mengambil ruang sisa */
            justify-content: center;  /* Memusatkan menu */
        }

        .nav-links a {
            text-decoration: none;
            color: #fff;
            font-size: 18px;
        }

        .nav-links a:hover {
            color: #e3b873;
        }

        .btn-custom {
            background-color: #8B4513; /* Coklat */
            color: white;
        }

        .btn-custom:hover {
            background-color: #6A3E13; /* Coklat lebih gelap saat dihover */
            color: white;
        }

        /* Alert Styles */
        .alert-custom {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <i class="bi bi-cup-hot"></i>Cafeku
        </div>
        <ul class="nav-links">
            <li><a href="dashboard">Home</a></li>
            <li><a href="{{ route('meja.index')}}">Meja</a></li>
            <li><a href="{{ route('menu.index')}}">Menu</a></li>
            <li><a href="{{ route('pesanan.index')}}">Pesanan</a></li>
        </ul>
    </nav>

    <!-- Display success and error messages -->
    <div class="container mt-3">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
    </div>

    <!-- Meja Section -->
    <div class="container mt-5">
        <h1 class="meja-header text-center">Daftar Meja Cafeku</h1>
        <div class="row">
            @foreach($tables as $table)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Meja {{ $table->table_number }}</h5>
                            <p class="price">Kapasitas: {{ $table->seating_capacity }} orang</p>

                            <!-- Menampilkan status ketersediaan meja -->
                            <p>Status: {{ $table->available ? 'Tersedia' : 'Tidak Tersedia' }}</p> <!-- Ganti is_available dengan available -->

                            @if($table->available) <!-- Ganti is_available dengan available -->
                                <!-- Link Arahkan ke Halaman Pemesanan Meja jika tersedia -->
                                <a href="{{ route('menu.index', $table->id) }}" class="btn btn-dark">Pilih Meja</a>
                            @else
                                <!-- Alert jika meja tidak tersedia -->
                                <button class="btn btn-secondary" disabled>Meja Tidak Tersedia</button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
