@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Detail Pesanan #{{ $pesanan->id }}</h1>
            <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5>Informasi Pembeli</h5>
            </div>
            <div class="card-body">
                <p><strong>Nama:</strong> {{ $pesanan->nama_pembeli }}</p>
                <p><strong>Alamat:</strong> {{ $pesanan->alamat }}</p>
                <p><strong>No. Telepon/WA:</strong> {{ $pesanan->no_telepon }}</p>
                <p><strong>Email:</strong> {{ $pesanan->email ?? '-' }}</p>
                <p><strong>Tanggal Pesan:</strong> {{ $pesanan->created_at->format('d M Y H:i') }}</p>
                <p><strong>Status Saat Ini:</strong>
                    <span class="badge
                        {{ $pesanan->status == 'pending' ? 'bg-warning' : '' }}
                        {{ $pesanan->status == 'diproses' ? 'bg-info' : '' }}
                        {{ $pesanan->status == 'dikirim' ? 'bg-primary' : '' }}
                        {{ $pesanan->status == 'selesai' ? 'bg-success' : '' }}">
                        {{ ucfirst($pesanan->status) }}
                    </span>
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-success text-white">
                <h5>Produk yang Dipesan</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan->details as $detail)
                            <tr>
                                <td>
                                    {{ $detail->produk->nama }}
                                    @if($detail->produk->gambar)
                                        <br><img src="{{ asset('storage/' . $detail->produk->gambar) }}" alt="{{ $detail->produk->nama }}" width="80" class="mt-2 rounded">
                                    @endif
                                </td>
                                <td>{{ $detail->jumlah }} kg</td>
                                <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total Harga:</td>
                            <td class="fw-bold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
