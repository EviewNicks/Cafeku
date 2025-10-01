<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard - CafeKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="{{ asset('css/index.css') }}" rel="stylesheet">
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
                <li><a href="#" class="hover:text-blue-300">User</a></li>
                <li><a href="#" class="hover:text-blue-300">Transaksi</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Content -->
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="row w-100">
        <!-- Main Content -->
        <div class="col-md-9 mx-auto">
            <div class="card border-0 shadow-sm rounded">
                <div class="card-header bg-yellow-950 text-white">
                    <h5 class="text-center">Welcome to CafeKu Dashboard</h5>
                </div>
                <div class="card-body">
                    <p class="text-center">
                        Selamat datang di dashboard CafeKu!
                    </p>
                    <div class="row text-center mt-4">
                        <!-- Products Card -->
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body">
                                    <h6>{{ \App\Models\Product::count() }} Menu</h6>
                                </div>
                            </div>
                        </div>
                        <!-- Products Card -->
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body">
                                    <h6>{{ \App\Models\Table::count() }} Meja</h6>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
