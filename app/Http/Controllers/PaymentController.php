<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Menampilkan daftar pembayaran.
     */
    public function index()
    {
        // Mengambil semua data pembayaran
        $payments = Payment::all();
        // Mengirim data ke view
        return view('payments.index', compact('payments'));
    }

    /**
     * Menyimpan pembayaran baru.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',  // Validasi jumlah lebih dari 1
            'payment_method' => 'required|string',
            'bank_code' => 'nullable|string|max:10',  // Kode Bank opsional, hanya untuk transfer
        ]);

        // Menyimpan pembayaran baru
        Payment::create([
            'name' => $request->name,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'bank_code' => $request->bank_code,
        ]);

        // Mengalihkan ke halaman daftar pembayaran dengan pesan sukses
        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil disimpan!');
    }
}
