<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;

class ReservasiController extends Controller
{
    public function create()
    {
        return view('Reservasi'); // Pastikan file Blade 'reservasis.blade.php' ada di folder resources/views
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i', // Pastikan format jam yang benar
            'people' => 'required|integer|min:1',
            'message' => 'nullable|string|max:500',
        ]);

        // Simpan data ke database
        Reservasi::create($request->all());

        // Redirect dengan pesan sukses
        return redirect()->route('reservasi.create')->with('success', 'Reservasi berhasil dibuat!');
    }
}
