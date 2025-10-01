<?php

namespace App\Http\Controllers;

use App\Models\Product; // Jangan lupa mengimpor model Product
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Method untuk menampilkan menu
    public function index(Request $request)
    {
        $products = Product::all();

        // Support JSON response untuk API client (Postman, mobile app, etc)
        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        }

        // Default: return view untuk web browser
        return view('menu.index', compact('products'));
    }

    // Method untuk dashboard menu
    public function dashboard()
    {
        // Fetch data untuk dashboard menu jika diperlukan
        return view('menu.dashboard'); // Return the view for the menu dashboard
    }

    // Method untuk mengarahkan ke halaman pembayaran
    public function goToPembayaran(Request $request)
    {
        // Pastikan data keranjang dikirim dalam bentuk JSON atau array
        $cartItems = $request->input('cart_items'); // Ambil data cart_items
        $cartTotal = $request->input('cart_total'); // Ambil total harga

        // Validasi data keranjang, pastikan ada item di keranjang
        if (empty($cartItems)) {
            return redirect()->route('menu.index')->with('error', 'Keranjang kosong!');
        }

        // Kirim data keranjang dan total ke halaman pembayaran
        return view('pembayaran.index', compact('cartItems', 'cartTotal'));
    }
}
