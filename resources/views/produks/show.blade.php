@extends('layouts.app')

@section('title', 'Detail Produk - ' . $produk->nama)

@section('content')
    <div class="container mt-5 mb-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">
                Detail Produk: {{ $produk->nama }}
                <i class="bi bi-fish ms-2 ikon-ikan"></i>
            </h1>
            <a href="{{ route('produks.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
            </a>
        </div>

        <!-- Card Detail -->
        <div class="card shadow-lg border-0">
            <div class="card-body p-4 p-md-5">
                <div class="row g-5">
                    <!-- Kolom Gambar (kiri) -->
                    <div class="col-md-5 text-center">
                        @if($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}"
                                 alt="{{ $produk->nama }}"
                                 class="img-fluid rounded shadow"
                                 style="max-height: 500px; object-fit: cover;">
                            <p class="text-muted mt-3 small">
                                Gambar produk ikan asin
                            </p>
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                 style="height: 400px; border: 2px dashed #ccc;">
                                <div class="text-center text-muted">
                                    <i class="bi bi-image fs-1"></i><br>
                                    <p class="mt-3">Belum ada gambar untuk produk ini</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Kolom Informasi (kanan) -->
                    <div class="col-md-7">
                        <div class="mb-4">
                            <h4 class="text-primary fw-bold">
                                <i class="bi bi-tag me-2"></i>Harga
                            </h4>
                            <h3 class="display-6 fw-bold text-dark">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="mb-4">
                            <h4 class="text-primary fw-bold">
                                <i class="bi bi-box-seam me-2"></i>Stok Tersedia
                            </h4>
                            <h4 class="fw-bold">
                                {{ $produk->stok }} pcs
                                @if($produk->stok <= 10)
                                    <span class="badge bg-danger ms-2">Stok Sedikit!</span>
                                @elseif($produk->stok == 0)
                                    <span class="badge bg-secondary ms-2">Habis</span>
                                @endif
                            </h4>
                        </div>

                        <div class="mb-4">
                            <h4 class="text-primary fw-bold">
                                <i class="bi bi-card-text me-2"></i>Deskripsi
                            </h4>
                            <p class="lead text-secondary">
                                {{ $produk->deskripsi ?? 'Tidak ada deskripsi untuk produk ini.' }}
                            </p>
                        </div>
                        <!-- Tombol Beli Sekarang di halaman detail -->
                        <div class="mt-6">
                            <form action="{{ route('cart.add', $produk->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="direct_checkout" value="1">
                                <button type="submit" class="btn btn-lg btn-primary w-100">
                                    <i class="bi bi-bag-check me-2"></i> Beli Sekarang
                                </button>
                            </form>
                        </div>

                        <!-- Tombol Aksi Tambahan (opsional) -->
                        <div class="mt-5">
                            <a href="{{ route('produks.edit', $produk) }}" class="btn btn-warning me-2">
                                <i class="bi bi-pencil me-2"></i>Edit Produk
                            </a>
                            <!-- Tombol baru -->
                            <form action="{{ route('cart.add', $produk->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                                </button>
                            </form>
                            <a href="{{ route('produks.index') }}" class="btn btn-outline-secondary ms-2">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
