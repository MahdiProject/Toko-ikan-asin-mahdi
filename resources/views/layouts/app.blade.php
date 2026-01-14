<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Ikan Asin - Asin Gurih, Rasa Mantap!</title>

    <!-- Bootstrap CSS (untuk table & button di halaman produk) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Tailwind + Custom Theme (untuk landing page) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'asin-primary': '#1E40AF',
                        'asin-accent': '#F59E0B',
                        'asin-dark': '#0F172A',
                        'asin-light': '#F8FAFC',
                    },
                    fontFamily: {
                        sans: ['Instrument Sans', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-b from-asin-light to-white dark:from-asin-dark dark:to-gray-900 text-gray-800 dark:text-gray-200 min-h-screen font-sans antialiased">

    <!-- Navbar Custom (versi awal kamu) -->
    <nav class="bg-asin-primary text-white shadow-lg fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <i class="bi bi-fish-fill text-3xl mr-3"></i>
                    <a href="{{ url('/') }}" class="text-2xl font-bold">Toko Ikan Asin</a>
                </div>

                <!-- Menu & Keranjang -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="hover:text-asin-accent transition">Beranda</a>
                    <a href="{{ route('produks.index') }}" class="hover:text-asin-accent transition">Produk</a>
                    <a href="{{ route('pesanan.index') }}" class="hover:text-asin-accent transition">Pesanan</a>

                    <!-- Link Keranjang (baru) -->
                    <a href="{{ route('cart.index') }}" class="hover:text-asin-accent transition flex items-center">
                        <i class="bi bi-cart-fill me-2 text-xl"></i> Keranjang
                        @if(session('cart'))
                            <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('produks.index') }}" class="bg-asin-accent text-asin-dark px-6 py-2 rounded-full font-semibold hover:bg-yellow-400 transition">
                        Lihat Semua Produk
                    </a>
                </div>

                <div class="md:hidden">
                    <button class="text-white focus:outline-none">
                        <i class="bi bi-list text-3xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Spacer supaya konten tidak tertutup navbar fixed -->
    <div class="h-16"></div>

    <!-- Konten Utama -->
    <main class="py-8">
        @yield('content')
    </main>

    <!-- Bootstrap JS (untuk interaksi button/table) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
