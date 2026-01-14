@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ url('/') }}" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
        </a>
    </div>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Daftar Produk Ikan Asin 🐟</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('produks.create') }}" class="btn btn-primary mb-3">+ Tambah Produk Baru</a>

        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Harga (Rp)</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                    <th>Gambar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produks as $produk)
                    <tr>
                        <td>{{ $produk->id }}</td>
                        <td>{{ $produk->nama }}</td>
                        <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                        <td>
                            {{ $produk->stok }} kg
                            @if($produk->stok <= 5)
                                <span class="badge bg-warning">Hampir Habis!</span>
                            @elseif($produk->stok == 0)
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('produks.show', $produk) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('produks.edit', $produk) }}" class="btn btn-warning btn-sm">Edit</a>

                            <!-- + Keranjang (sudah ada) -->
                            <form action="{{ route('cart.add', $produk->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-cart-plus me-1"></i> + Keranjang
                                </button>
                            </form>

                            <!-- Beli Sekarang (baru) -->
                            <form action="{{ route('cart.add', $produk->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="direct_checkout" value="1"> <!-- Flag untuk langsung checkout -->
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-bag-check me-1"></i> Beli Sekarang
                                </button>
                            </form>

                            <form action="{{ route('produks.destroy', $produk) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                        <td>
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" width="80" class="img-thumbnail">
                            @else
                                Tidak ada gambar
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
