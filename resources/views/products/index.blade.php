<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="{{ asset('css/index.css')}}" rel="stylesheet">

</head>
<body>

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
                <li><a href="payments" class="hover:text-blue-300">Transaksi</a></li>
            </ul>
        </div>
    </div>
</nav>




<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded">
                <div class="card-header">
                    Menu Produk CafeKu
                </div>
                    <div class="card-body">
                        <div class="mb-3 text-end">
                            <a href="{{ route('products.create') }}" class="btn btn-success">Tambah Produk</a>
                        </div>
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col" class="text-center">GAMBAR</th>
                                    <th scope="col" class="text-center">PRODUK</th>
                                    <th scope="col" class="text-center">HARGA</th>
                                    <th scope="col" class="text-center">STOK</th>
                                    <th scope="col" class="text-center">FITUR</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                    <td class="text-center d-flex justify-content-center align-items-center" style="height: 120px;">
                                    <img src="{{ asset('/storage/products/'.$product->image) }}" class="rounded" style="width: 120px; height: 120px; object-fit: cover;">
                                    </td>

                                        <td class="text-center">{{ $product->title }}</td>
                                        <td class="text-center">{{ "Rp " . number_format($product->price, 2, ',', '.') }}</td>
                                        <td class="text-center">{{ $product->stock }}</td>
                                        <td class="text-center">
                                            <form onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');" action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-dark">Lihat</a>
                                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            <div class="alert alert-warning">Belum ada data produk yang tersedia.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

</body>
</html>
