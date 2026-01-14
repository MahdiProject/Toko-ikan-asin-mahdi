@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1 class="text-center mb-4">Keranjang Belanja 🛒</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('cart') && count(session('cart')) > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $item)
                            @php
                                $subtotal = $item['harga'] * $item['jumlah'];
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td>
                                    @if($item['gambar'])
                                        <img src="{{ asset('storage/' . $item['gambar']) }}" alt="{{ $item['nama'] }}" width="80" class="rounded">
                                    @else
                                        <i class="bi bi-fish text-secondary"></i>
                                    @endif
                                </td>
                                <td>{{ $item['nama'] }}</td>
                                <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                <td>{{ $item['jumlah'] }} kg</td>
                                <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total:</td>
                            <td class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('checkout.form') }}" class="btn btn-success btn-lg">
                    <i class="bi bi-credit-card me-2"></i> Checkout Sekarang
                </a>
            </div>
        @else
            <div class="alert alert-info text-center">
                Keranjang kamu kosong. Yuk belanja dulu!
                <br><br>
                <a href="{{ route('produks.index') }}" class="btn btn-primary">Lihat Produk</a>
            </div>
        @endif
    </div>
@endsection
