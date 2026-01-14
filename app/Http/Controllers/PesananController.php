<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        // Ambil semua pesanan, urut terbaru dulu
        $pesanans = Pesanan::with('details.produk')->latest()->get();

        return view('pesanan.index', compact('pesanans'));
    }

    public function show($id)
    {
        $pesanan = Pesanan::with('details.produk')->findOrFail($id);

        return view('pesanan.show', compact('pesanan'));
    }

    // Opsional: Update status (misal dari pending ke diproses)
    public function updateStatus(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diupdate!');
    }
}
