<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Data; // Pastikan model diimpor dengan benar

class DataController extends Controller
{
    public function index()
    {
        // Ambil semua data dari tabel `data`
        $data = Data::all();

        // Kirim data ke view 'dashboard'
        return view('dashboardA', compact('data'));
    }
}
