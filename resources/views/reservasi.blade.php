<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi - Cafeku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4');
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            max-width: 500px;
            width: 100%;
            background: #222;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            text-align: center;
        }
        h1 {
            color: #e3b873;
            margin-bottom: 20px;
            font-size: 1.5em;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9em;
            color: #ddd;
        }
        input, select {
            width: 100%;
            padding: 6px;
            background: #333;
            border: 1px solid #444;
            border-radius: 5px;
            color: #fff;
            font-size: 0.8em;
            transition: 0.3s ease-in-out;
        }
        input:focus, select:focus {
            border-color: #e3b873;
            outline: none;
        }
        button {
            width: 100%;
            padding: 8px;
            background: #e3b873;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: #111;
            font-weight: bold;
            font-size: 0.9em;
            transition: 0.3s;
        }
        button:hover {
            background: #d2a566;
        }
        .error {
            color: #ff6b6b;
            font-size: 0.8em;
            margin-top: 5px;
        }
        .alert {
            margin-bottom: 20px;
            padding: 8px;
            background: #28a745;
            color: #fff;
            border-radius: 5px;
        }
        .back-button {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 20px;
            background: #444;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1em;
            text-align: center;
            cursor: pointer;
        }
        .back-button:hover {
            background: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Reservasi Meja</h1>
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        <form action="{{ route('reservasi.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama">Nama Anda</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
                @error('nama')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="tanggal_reservasi">Tanggal Reservasi</label>
                <input type="date" id="tanggal_reservasi" name="tanggal_reservasi" value="{{ old('tanggal_reservasi') }}" required>
                @error('tanggal_reservasi')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="waktu_reservasi">Waktu Reservasi</label>
                <input type="time" id="waktu_reservasi" name="waktu_reservasi" value="{{ old('waktu_reservasi') }}" required>
                @error('waktu_reservasi')<div class="error">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('meja.index') }}" class="back-button">SELESAI</a>

        </form>

        <!-- Back to Dashboard Button -->
    </div>
</body>
</html>
