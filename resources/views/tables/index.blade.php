<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Meja - CafeKu</title>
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
                <li><a href="{{route('users.index')}}" class="hover:text-blue-300">User</a></li>
                <li><a href="payment" class="hover:text-blue-300">Transaksi</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded">
                <div class="card-header">
                    List Meja - CafeKu
                </div>
                <div class="card-body">
                <div class="mb-3 text-end">
                            <a href="{{ route('tables.create') }}" class="btn btn-success">Tambah Meja</a>
                        </div>
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="text-center">Nomor Meja</th>
                                <th scope="col" class="text-center">Kapasitas Duduk</th>
                                <th scope="col" class="text-center">Tersedia/Tidak Tersedia</th>
                                <th scope="col" class="text-center">Fitur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tables as $table)
                                <tr>
                                    <td class="text-center">{{ $table->table_number }}</td>
                                    <td class="text-center">{{ $table->seating_capacity }}</td>
                                    <td class="text-center">
                                        @if ($table->available)
                                            <span class="badge bg-success">Tersedia</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Tersedia</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('tables.edit', $table->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('tables.destroy', $table->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this table?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        <div class="alert alert-warning">No tables available.</div>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
