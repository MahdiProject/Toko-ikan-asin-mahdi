@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <a href="{{ url('/') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
        </a>
    </div>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Checkout Pesanan</h1>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5>Informasi Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('checkout.process') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_pembeli" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No. Telepon / WA</label>
                                <input type="text" name="no_telepon" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email (opsional)</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100">Konfirmasi Pesanan</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5>Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        @foreach($cart as $item)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $item['nama'] }} (x{{ $item['jumlah'] }})</span>
                                <span>Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total:</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
