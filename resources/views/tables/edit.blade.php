<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Table - CafeKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/edit.css')}}" rel="stylesheet">
</head>
<body>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header">Edit Meja</div>
                    <div class="card-body">
                        <form action="{{ route('tables.update', $table->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-4">
                                <label class="font-weight-bold">Nomor Meja</label>
                                <input type="text" class="form-control @error('table_number') is-invalid @enderror" name="table_number" value="{{ old('table_number', $table->table_number) }}" placeholder="Enter Table Number">
                                @error('table_number')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="font-weight-bold">Kapasitas Duduk</label>
                                <input type="number" class="form-control @error('seating_capacity') is-invalid @enderror" name="seating_capacity" value="{{ old('seating_capacity', $table->seating_capacity) }}" placeholder="Enter Seating Capacity">
                                @error('seating_capacity')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="font-weight-bold">Tersedia/Tidak Tersedia</label>
                                <select class="form-control @error('available') is-invalid @enderror" name="available">
                                    <option value="1" {{ old('available', $table->available) == 1 ? 'selected' : '' }}>Tersedia</option>
                                    <option value="0" {{ old('available', $table->available) == 0 ? 'selected' : '' }}>Tidak Tersedia</option>
                                </select>
                                @error('available')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-md btn-primary me-2">Simpan</button>
                                <button type="reset" class="btn btn-md btn-warning">Reset</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
