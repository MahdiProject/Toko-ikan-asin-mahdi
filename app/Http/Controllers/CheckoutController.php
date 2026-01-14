<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function form()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        $total = collect($cart)->sum(fn($item) => $item['harga'] * $item['jumlah']);

        return view('checkout.form', compact('cart', 'total'));
    }

    public function process(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'alamat'       => 'required|string|max:255',
            'no_telepon'   => 'required|string|max:20',
            'email'        => 'nullable|email|max:255',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        // Hitung total harga
        $total = collect($cart)->sum(fn($item) => $item['harga'] * $item['jumlah']);

        // Simpan pesanan utama
        $pesanan = Pesanan::create([
            'nama_pembeli'  => $request->nama_pembeli,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
            'no_telepon'    => $request->no_telepon,
            'total_harga'   => $total,
            'status'        => 'pending',
        ]);

        // Simpan detail pesanan DAN kurangi stok
        foreach ($cart as $id => $item) {
            DetailPesanan::create([
                'pesanan_id'    => $pesanan->id,
                'produk_id'     => $id,
                'jumlah'        => $item['jumlah'],
                'harga_satuan'  => $item['harga'],
                'subtotal'      => $item['harga'] * $item['jumlah'],
            ]);

            // Kurangi stok produk
            $produk = Produk::findOrFail($id);

            if ($produk->stok < $item['jumlah']) {
                // Rollback: hapus pesanan dan detailnya
                $pesanan->details()->delete();
                $pesanan->delete();

                return redirect()->back()->with('error', "Stok {$produk->nama} tidak cukup! Sisa: {$produk->stok}");
            }

            $produk->decrement('stok', $item['jumlah']);
        }

        // Kosongkan keranjang setelah berhasil
        session()->forget('cart');

        return redirect()->route('produks.index')
            ->with('success', 'Pesanan berhasil dikonfirmasi! Stok sudah dikurangi.');
    }
}
