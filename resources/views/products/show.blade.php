<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Show Products - SantriKoding.com</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/show.css')}}" rel="stylesheet">


</head>
<body>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-5">
                        <div class="card product-image">
                            <div class="card-body p-0">
                                <img src="{{ asset('/storage/products/'.$product->image) }}" class="rounded w-100" style="max-height: 400px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card product-info">
                            <div class="card-body">
                                <h3 class="product-title">{{ $product->title }}</h3>
                                <p class="price">{{ "Rp " . number_format($product->price, 2, ',', '.') }}</p>
                                <hr/>
                                <p class="description">{!! $product->description !!}</p>
                                <hr/>
                                <p><strong>Stock:</strong> {{ $product->stock }}</p>
                                <a href="{{ route('products.index') }}" class="btn btn-back mt-4">Kembali ke Produk</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
