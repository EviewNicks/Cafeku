<?php

namespace App\Http\Controllers;

use App\Models\Payment; // Pastikan Anda menggunakan model Payment
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Menampilkan halaman pembayaran.
     */
    public function index()
    {
        return view('pembayaran.index'); // Halaman tempat pembayaran dilakukan
    }

    /**
     * Memproses pembayaran dan menyimpan data transaksi.
     */
    public function process(Request $request)
    {
        // Validasi input: Pastikan metode pembayaran dipilih
        $request->validate([
            'pembayaran' => 'required|in:qris,transfer', // Validasi metode pembayaran
        ]);

        // Ambil metode pembayaran yang dipilih
        $paymentMethod = $request->input('pembayaran');

        // Tentukan pesan berdasarkan metode pembayaran
        $message = match ($paymentMethod) {
            'qris' => 'Pembayaran berhasil menggunakan metode QRIS.',
            'transfer' => 'Pembayaran berhasil menggunakan metode Transfer Bank.',
        };

        // Menyimpan data transaksi pembayaran ke dalam database
        $payment = Payment::create([
            'name' => auth()->user()->name, // Menggunakan nama user yang sedang login
            'amount' => $request->input('amount'), // Ambil total pembayaran dari input
            'payment_method' => $paymentMethod,
            'bank_code' => $request->input('bank_code', null), // Mengambil bank code jika ada
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('payment.transaksi')->with('success', $message);
    }

    /**
     * Menyimpan data pesanan ke keranjang dan database.
     */
    public function store(Request $request)
    {
        // Ambil data dari request
        $cartItems = json_decode($request->input('cart_items'), true);
        $cartTotal = $request->input('cart_total');

        // Simpan setiap item pesanan ke database
        foreach ($cartItems as $item) {
            Pesanan::create([
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'] ?? 1, // Default quantity 1 jika tidak ada
            ]);
        }

        // Setelah pesanan disimpan, lanjutkan ke proses pembayaran
        return redirect()->route('menu.pembayaran.form', ['total' => $cartTotal])->with('success', 'Pesanan berhasil diproses. Silakan lanjutkan pembayaran.');
    }
}
