<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $cart = session()->get('cart', []);

        // Jika sudah ada di keranjang, tambah jumlah
        if (isset($cart[$id])) {
            $cart[$id]['jumlah']++;
        } else {
            $cart[$id] = [
                'nama' => $produk->nama,
                'harga' => $produk->harga,
                'jumlah' => 1,
                'gambar' => $produk->gambar,
            ];
        }

        session()->put('cart', $cart);

        // Kalau "Beli Sekarang" (direct checkout)
        if ($request->has('direct_checkout')) {
            return redirect()->route('checkout.form')->with('success', 'Produk ditambahkan dan siap checkout!');
        }

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['jumlah'] = max(1, $request->jumlah);
            session(['cart' => $cart]);
        }
        return redirect()->route('cart.index')->with('success', 'Jumlah diperbarui!');
    }

    public function remove($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang!');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Keranjang dikosongkan!');
    }
}
