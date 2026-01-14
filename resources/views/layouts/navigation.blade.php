<nav class="bg-asin-primary text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ url('/') }}">
                    <i class="bi bi-fish-fill text-3xl mr-3"></i>
                    <span class="text-2xl font-bold">Toko Ikan Asin</span>
                </a>
            </div>

            <!-- Navigation Links (Desktop) -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="hover:text-asin-accent transition">Beranda</a>
                <a href="{{ route('produks.index') }}" class="hover:text-asin-accent transition">Produk</a>
                <a href="{{ route('pesanan.index') }}" class="hover:text-asin-accent transition">Pesanan</a>
            </div>

            <!-- User Menu (Desktop) -->
            <div class="hidden md:flex items-center">
                @auth
                    <div class="relative">
                        <button class="flex items-center focus:outline-none">
                            <span class="mr-2">{{ Auth::user()->name ?? 'Pengguna' }}</span>
                            <i class="bi bi-person-circle text-2xl"></i>
                        </button>

                        <div class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg py-1 z-50 hidden group-hover:block">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                Profil
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-md hover:bg-asin-accent hover:text-asin-dark transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="ml-4 px-4 py-2 bg-asin-accent text-asin-dark rounded-md hover:bg-yellow-400 transition">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="md:hidden">
                <button class="text-white focus:outline-none">
                    <i class="bi bi-list text-3xl"></i>
                </button>
            </div>
        </div>
    </div>
</nav>
