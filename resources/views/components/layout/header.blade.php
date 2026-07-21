<header class="fixed top-0 left-0 w-full z-50 transition-all duration-500 py-6" id="main-header" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        <div class="flex justify-between items-center bg-white/80 backdrop-blur-xl rounded-xl py-3 px-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white/20">
            <a href="{{ route('home') }}" class="flex items-center gap-2 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span class="font-sans font-extrabold text-2xl text-primary">BPR KR</span>
            </a>
            <nav class="hidden lg:flex items-center gap-10">
                <a class="text-primary font-medium text-sm hover:opacity-70 transition-all rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" href="{{ route('home') }}">Home</a>
                <div class="relative group">
                    <button class="text-on-surface-variant font-medium text-sm hover:text-primary transition-all flex items-center gap-1.5 py-2 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" aria-haspopup="true" aria-expanded="false">
                        Tentang kami
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform duration-300 group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div class="absolute top-full left-0 w-48 bg-white rounded-xl shadow-[0_10px_40px_rgb(0,0,0,0.08)] border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-focus-within:opacity-100 group-focus-within:visible transition-all duration-300 translate-y-3 group-hover:translate-y-0 group-focus-within:translate-y-0 flex flex-col py-3 z-50">
                        <div class="absolute -top-4 left-0 w-full h-4 bg-transparent"></div>
                        <a href="{{ route('tentang-kami.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary">Tentang Kami</a>
                        <a href="{{ route('tentang-kami.pengurus') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary">Pengurus</a>
                        <a href="{{ route('reports.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary">Laporan Keuangan</a>
                        <a href="{{ route('promotions.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary">Promo Produk</a>
                    </div>
                </div>

                <div class="relative group">
                    <button class="text-on-surface-variant font-medium text-sm hover:text-primary transition-all flex items-center gap-1.5 py-2 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" aria-haspopup="true" aria-expanded="false">
                        Produk
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform duration-300 group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div class="absolute top-full left-0 w-44 bg-white rounded-xl shadow-[0_10px_40px_rgb(0,0,0,0.08)] border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-focus-within:opacity-100 group-focus-within:visible transition-all duration-300 translate-y-3 group-hover:translate-y-0 group-focus-within:translate-y-0 flex flex-col py-3 z-50">
                        <div class="absolute -top-4 left-0 w-full h-4 bg-transparent"></div>
                        <a href="/produk/loan" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary">Pinjaman</a>
                        <a href="/produk/saving" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary">Simpanan</a>
                    </div>
                </div>
                <a class="text-on-surface-variant font-medium text-sm hover:text-primary transition-all rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" href="{{ route('layanan.index') }}">Layanan</a>
                <a class="text-on-surface-variant font-medium text-sm hover:text-primary transition-all rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" href="{{ route('informasi.index') }}">Informasi</a>
            </nav>

            <a href="{{ route('eform.create') }}" class="hidden lg:inline-flex bg-primary text-white px-7 py-2.5 rounded-lg font-sans text-sm font-bold shadow-md hover:bg-primary-container hover:-translate-y-0.5 transition-all duration-300">
                Buka Rekening
            </a>

            <!-- Mobile menu button -->
            <button type="button" @click="mobileOpen = !mobileOpen" class="lg:hidden text-primary p-2 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" :aria-expanded="mobileOpen.toString()" aria-label="Buka menu">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileOpen" x-cloak x-transition @click.outside="mobileOpen = false"
             class="lg:hidden mt-2 bg-white rounded-xl shadow-[0_10px_40px_rgb(0,0,0,0.08)] border border-gray-100 py-3 px-2">
            <nav class="flex flex-col">
                <a href="{{ route('home') }}" class="px-4 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition-colors">Home</a>
                <span class="px-4 pt-3 pb-1 text-xs font-bold text-gray-400">Tentang kami</span>
                <a href="{{ route('tentang-kami.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition-colors">Tentang Kami</a>
                <a href="{{ route('tentang-kami.pengurus') }}" class="px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition-colors">Pengurus</a>
                <a href="{{ route('reports.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition-colors">Laporan Keuangan</a>
                <a href="{{ route('promotions.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition-colors">Promo Produk</a>
                <span class="px-4 pt-3 pb-1 text-xs font-bold text-gray-400">Produk</span>
                <a href="/produk/loan" class="px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition-colors">Pinjaman</a>
                <a href="/produk/saving" class="px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition-colors">Simpanan</a>
                <a href="{{ route('layanan.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition-colors mt-2">Layanan</a>
                <a href="{{ route('informasi.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-700 hover:text-primary hover:bg-gray-50 rounded-lg transition-colors">Informasi</a>
                <a href="{{ route('eform.create') }}" class="mt-3 bg-primary text-white px-6 md:px-7 py-3 rounded-lg font-sans text-sm font-bold shadow-md hover:bg-primary-container hover:-translate-y-0.5 transition-all duration-300 text-center">Buka Rekening</a>
            </nav>
        </div>
    </div>
</header>
