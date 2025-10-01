<!-- resources/views/auth/register.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Cafeku</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            color: #5a4636;
            font-family: 'Georgia', serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            margin-top: 5rem;
        }
        .card {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.2);
        }
        .card-header {
            background-color: #8c5b3e;
            color: #fff;
            border-top-left-radius: .25rem;
            border-top-right-radius: .25rem;
        }
        .btn-primary {
            background-color: #8c5b3e;
            border: none;
        }
        .btn-primary:hover {
            background-color: #6e4a32;
        }
        a {
            color: #8c5b3e;
        }
        a:hover {
            color: #6e4a32;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h2>Daftar di Cafeku</h2>
                        <p>Buat akun baru untuk melanjutkan</p>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="name">Nama:</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Masukkan nama Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan email Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="password">Kata Sandi:</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Konfirmasi Kata Sandi:</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Konfirmasi kata sandi" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
