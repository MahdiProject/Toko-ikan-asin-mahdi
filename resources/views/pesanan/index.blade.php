@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1 class="text-center mb-4">Riwayat Pesanan 🛒</h1>

        @if($pesanans->isEmpty())
            <div class="alert alert-info text-center">
                Belum ada pesanan yang masuk. Tunggu pembeli ya!
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Nama Pembeli</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanans as $pesanan)
                            <tr>
                                <td>#{{ $pesanan->id }}</td>
                                <td>{{ $pesanan->nama_pembeli }}</td>
                                <td>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge
                                        {{ $pesanan->status == 'pending' ? 'bg-warning' : '' }}
                                        {{ $pesanan->status == 'diproses' ? 'bg-info' : '' }}
                                        {{ $pesanan->status == 'dikirim' ? 'bg-primary' : '' }}
                                        {{ $pesanan->status == 'selesai' ? 'bg-success' : '' }}">
                                        {{ ucfirst($pesanan->status) }}
                                    </span>
                                </td>
                                <td>{{ $pesanan->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('pesanan.show', $pesanan->id) }}" class="btn btn-info btn-sm">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="text-center mt-4">
            <a href="{{ route('produks.index') }}" class="btn btn-primary">Kembali ke Daftar Produk</a>
        </div>
    </div>
@endsection
