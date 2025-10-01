<?php

namespace App\Http\Controllers;

use App\Models\Table; // Mengimpor model Table
use Illuminate\Http\Request;

class MejaController extends Controller
{
    // Method untuk menampilkan daftar meja
    public function index()
    {
        // Mengambil semua data meja dan menyertakan status ketersediaan
        $tables = Table::all(); // Mengambil semua data dari tabel 'tables'
        
        // Kirim data meja yang termasuk status ketersediaan
        return view('meja.index', compact('tables'));
    }

    // Method untuk dashboard meja
    public function dashboard()
    {
        // Fetch data untuk dashboard meja jika diperlukan
        return view('meja.dashboard'); // Return the view for the meja dashboard
    }

    // Method untuk mengarahkan ke halaman pembayaran setelah memilih meja
    public function goToPembayaran(Request $request)
    {
        // Ambil data meja yang dipilih dari request
        $selectedTable = $request->input('selected_table'); // Ambil data meja yang dipilih
        $cartTotal = $request->input('cart_total'); // Ambil total harga pesanan

        // Validasi jika meja yang dipilih tidak tersedia
        $table = Table::find($selectedTable); // Mencari meja berdasarkan ID dari tabel 'tables'

        if (!$table || !$table->available) { // Pastikan menggunakan kolom 'available'
            return redirect()->route('meja.index')->with('error', 'Meja yang Anda pilih tidak tersedia atau sudah dipesan.');
        }

        // Kirim data meja dan total harga ke halaman pembayaran
        return view('pembayaran.index', compact('selectedTable', 'cartTotal'));
    }

    // Method untuk memperbarui status meja (misalnya ketika meja dipesan)
    public function updateStatus(Request $request, $id)
    {
        // Temukan meja berdasarkan ID
        $table = Table::findOrFail($id); // Mencari meja berdasarkan ID dari tabel 'tables'

        // Periksa jika meja sudah dipesan atau tidak tersedia
        if (!$table->available) { // Pastikan menggunakan kolom 'available'
            return redirect()->route('meja.index')->with('error', 'Meja sudah dipesan.');
        }

        // Update status meja menjadi tidak tersedia
        $table->available = false; // Tandai meja tidak tersedia
        $table->save(); // Simpan perubahan

        return redirect()->route('meja.index')->with('success', 'Meja telah dipesan dan tidak tersedia lagi.');
    }
}
