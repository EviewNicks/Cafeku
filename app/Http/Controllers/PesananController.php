<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Menampilkan daftar pesanan.
     */
    public function index()
    {
        $pesanan = Pesanan::all(); // Mengambil semua data pesanan
        return view('pesanan.index', compact('pesanan'));
    }

    /**
     * Menampilkan form untuk membuat pesanan baru.
     */
    public function create()
    {
        return view('pesanan.create');
    }

    /**
     * Menyimpan pesanan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'cafe_id' => 'required|integer',
            'status' => 'required|in:pending,completed,canceled',
            'total_harga' => 'required|numeric',
            'tanggal_pesanan' => 'nullable|date',
        ]);

        Pesanan::create($request->all());

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pesanan.
     */
    public function show($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        return view('pesanan.show', compact('pesanan'));
    }

    /**
     * Menampilkan form untuk mengedit pesanan.
     */
    public function edit($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        return view('pesanan.edit', compact('pesanan'));
    }

    /**
     * Memperbarui pesanan di database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'cafe_id' => 'required|integer',
            'status' => 'required|in:pending,completed,canceled',
            'total_harga' => 'required|numeric',
            'tanggal_pesanan' => 'nullable|date',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update($request->all());

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    /**
     * Menghapus pesanan dari database.
     */
    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}