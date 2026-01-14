<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Ikan Asin - Asin Gurih, Rasa Mantap!</title>

    <!-- Tailwind + Custom Theme -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'asin-primary': '#1E40AF',      // biru laut
                        'asin-accent': '#F59E0B',       // kuning ikan asin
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

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
</head>
<body class="bg-gradient-to-b from-asin-light to-white dark:from-asin-dark dark:to-gray-900 text-gray-800 dark:text-gray-200 min-h-screen font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-asin-primary text-white shadow-lg fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <i class="bi bi-fish-fill text-3xl mr-3"></i>
                    <span class="text-2xl font-bold">Toko Ikan Asin</span>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#produk" class="hover:text-asin-accent transition">Produk Unggulan</a>
                    <a href="#keunggulan" class="hover:text-asin-accent transition">Keunggulan</a>
                    <a href="#testimoni" class="hover:text-asin-accent transition">Testimoni</a>
                    <a href="{{ route('produks.index') }}" class="bg-asin-accent text-asin-dark px-6 py-2 rounded-full font-semibold hover:bg-yellow-400 transition">
                        Lihat Semua Produk
                    </a>
                </div>

                <button class="md:hidden text-3xl">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 bg-gradient-to-br from-asin-primary to-blue-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
                        Ikan Asin <span class="text-asin-accent">Asli</span><br>
                        Rasa Gurih Maksimal
                    </h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90">
                        Ikan asin kering premium dari nelayan lokal. Tanpa pengawet, tanpa pewarna. Siap antar ke rumahmu!
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('produks.index') }}" class="bg-asin-accent text-asin-dark px-10 py-5 rounded-full font-bold text-lg hover:bg-yellow-400 transition text-center">
                            Belanja Sekarang
                        </a>
                        <a href="#produk" class="border-2 border-white px-10 py-5 rounded-full font-bold text-lg hover:bg-white hover:text-asin-primary transition text-center">
                            Lihat Produk
                        </a>
                    </div>
                </div>

                <div class="relative">
                    <img src="/storage/images/telang.jpg" alt="Ikan Asin" class="rounded-3xl shadow-2xl w-full object-cover h-96 md:h-[500px]">
                    <div class="absolute -bottom-6 -right-6 bg-asin-accent text-asin-dark px-8 py-4 rounded-xl shadow-lg font-bold text-xl">
                        Mulai dari Rp 35.000
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Produk Unggulan -->
    <section id="produk" class="py-20 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4">Produk Unggulan</h2>
            <p class="text-center text-gray-600 dark:text-gray-400 mb-12 max-w-2xl mx-auto">
                Pilihan terbaik dari nelayan lokal dengan kualitas terjamin dan rasa yang mantap
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($produksUnggulan ?? [] as $produk)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition group">
                        <div class="relative h-64 overflow-hidden">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @else
                                <div class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                    <i class="bi bi-fish text-6xl text-gray-400"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 right-4 bg-asin-accent text-asin-dark px-4 py-1 rounded-full font-bold">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2">{{ $produk->nama }}</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">{{ $produk->deskripsi ?? 'Ikan asin premium, gurih, dan tahan lama.' }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">Stok: {{ $produk->stok }} pcs</span>
                                <a href="{{ route('produks.show', $produk) }}" class="bg-asin-primary text-white px-6 py-2 rounded-full hover:bg-blue-700 transition">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 text-gray-500 dark:text-gray-400">
                        Belum ada produk unggulan. Tambahkan dulu di dashboard!
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('produks.index') }}" class="inline-block bg-asin-primary text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-blue-700 transition">
                    Lihat Semua Produk →
                </a>
            </div>
        </div>
    </section>

    <!-- Keunggulan -->
    <section id="keunggulan" class="py-20 bg-gradient-to-br from-asin-primary/10 to-blue-50 dark:from-gray-900 dark:to-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-16">Kenapa Pilih Toko Ikan Asin Kami?</h2>

            <div class="grid md:grid-cols-3 gap-10">
                <div class="text-center p-8 bg-white dark:bg-gray-800 rounded-2xl shadow-lg">
                    <div class="w-20 h-20 mx-auto mb-6 bg-asin-accent rounded-full flex items-center justify-center text-4xl">
                        <i class="bi bi-fish"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Bahan Asli</h3>
                    <p class="text-gray-600 dark:text-gray-400">100% ikan segar dari nelayan lokal, tanpa pengawet kimia.</p>
                </div>

                <div class="text-center p-8 bg-white dark:bg-gray-800 rounded-2xl shadow-lg">
                    <div class="w-20 h-20 mx-auto mb-6 bg-asin-accent rounded-full flex items-center justify-center text-4xl">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Pengiriman Cepat</h3>
                    <p class="text-gray-600 dark:text-gray-400">Pengiriman aman dan cepat ke seluruh wilayah Indonesia.</p>
                </div>

                <div class="text-center p-8 bg-white dark:bg-gray-800 rounded-2xl shadow-lg">
                    <div class="w-20 h-20 mx-auto mb-6 bg-asin-accent rounded-full flex items-center justify-center text-4xl">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Kualitas Terjamin</h3>
                    <p class="text-gray-600 dark:text-gray-400">Proses pengasinan tradisional dengan standar higienis tinggi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni -->
    <section id="testimoni" class="py-20 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-16">Apa Kata Pelanggan Kami</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-2xl shadow">
                    <div class="flex mb-4">
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                    </div>
                    <p class="italic mb-6">"Ikan asinnya enak banget, gurihnya pas, cocok buat lauk sehari-hari. Pengiriman juga cepat!"</p>
                    <div class="font-bold">Budi - Jakarta</div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-2xl shadow">
                    <div class="flex mb-4">
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                    </div>
                    <p class="italic mb-6">"Sudah langganan 6 bulan, kualitas tetap terjaga. Recommended banget!"</p>
                    <div class="font-bold">Siti - Surabaya</div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-2xl shadow">
                    <div class="flex mb-4">
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-fill text-yellow-400"></i>
                        <i class="bi bi-star-half text-yellow-400"></i>
                    </div>
                    <p class="italic mb-6">"Harga bersaing, rasa mantap, packaging aman. Puas sekali!"</p>
                    <div class="font-bold">Andi - Bandung</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="py-20 bg-asin-primary text-white text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Siap Nikmati Ikan Asin Asli?</h2>
            <p class="text-xl mb-10 opacity-90">Jangan tunggu lagi! Pesan sekarang dan rasakan gurihnya ikan asin terbaik.</p>
            <a href="{{ route('produks.index') }}" class="inline-block bg-asin-accent text-asin-dark px-12 py-6 rounded-full text-2xl font-bold hover:bg-yellow-400 transition transform hover:scale-105">
                Mulai Belanja Sekarang →
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-asin-dark text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex justify-center items-center mb-6">
                <i class="bi bi-fish-fill text-4xl mr-3 text-asin-accent"></i>
                <span class="text-2xl font-bold">Toko Ikan Asin</span>
            </div>
            <p class="mb-4">&copy; {{ date('Y') }} Toko Ikan Asin. All rights reserved.</p>
            <div class="flex justify-center gap-6 text-2xl">
                <a href="#" class="hover:text-asin-accent"><i class="bi bi-whatsapp"></i></a>
                <a href="#" class="hover:text-asin-accent"><i class="bi bi-instagram"></i></a>
                <a href="#" class="hover:text-asin-accent"><i class="bi bi-facebook"></i></a>
            </div>
        </div>
    </footer>

</body>
</html>
