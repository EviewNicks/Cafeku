<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daftar Pembayaran - CafeKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="{{ asset('css/index.css')}}" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="bg-yellow-950 shadow">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="text-white text-2xl font-semibold">
                    <a href="dashboard" class="hover:text-blue-300">CafeKu</a>
                </div>
                <!-- Menu Items -->
                <ul class="hidden md:flex space-x-8 text-white font-medium">
                    <li><a href="products" class="hover:text-blue-300">Menu</a></li>
                    <li><a href="tables" class="hover:text-blue-300">Meja</a></li>
                    <li><a href="payments" class="hover:text-blue-300">Pembayaran</a></li>
                    <li><a href="#" class="hover:text-blue-300">Transaksi</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-header">
                        Daftar Pembayaran - CafeKu
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col" class="text-center">ID</th>
                                    <th scope="col" class="text-center">Nama</th>
                                    <th scope="col" class="text-center">Jumlah</th>
                                    <th scope="col" class="text-center">Metode Pembayaran</th>
                                    <th scope="col" class="text-center">Kode Bank</th>
                                    <th scope="col" class="text-center">Tanggal Dibuat</th>
                                    <th scope="col" class="text-center">Tanggal Diubah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($payments as $payment)
                                    <tr>
                                        <td class="text-center">{{ $payment->id }}</td>
                                        <td class="text-center">{{ $payment->name }}</td>
                                        <td class="text-center">{{ number_format($payment->amount, 2, ',', '.') }}</td>
                                        <td class="text-center">{{ ucfirst($payment->payment_method) }}</td>
                                        <td class="text-center">{{ $payment->bank_code ?? 'N/A' }}</td>
                                        <td class="text-center">{{ $payment->created_at->format('d-m-Y H:i:s') }}</td>
                                        <td class="text-center">{{ $payment->updated_at->format('d-m-Y H:i:s') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="alert alert-warning">Tidak ada pembayaran yang tersedia.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
