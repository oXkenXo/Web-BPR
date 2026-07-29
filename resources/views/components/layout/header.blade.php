@php
    $activeMenu = 'home';
    if (request()->routeIs('tentang-kami.*') || request()->routeIs('reports.*')) {
        $activeMenu = 'tentang-kami';
    } elseif (request()->is('produk*')) {
        $activeMenu = 'produk';
    } elseif (request()->routeIs('layanan.simulasi-pinjaman')) {
        $activeMenu = 'simulasi';
    } elseif (request()->routeIs('layanan.*')) {
        $activeMenu = 'layanan';
    } elseif (request()->routeIs('informasi.*') || request()->routeIs('promotions.*') || request()->routeIs('news.*') || request()->is('informasi*')) {
        $activeMenu = 'informasi';
    } elseif (request()->routeIs('home')) {
        $activeMenu = 'home';
    } else {
        $activeMenu = '';
    }

    $navCategories = \Illuminate\Support\Facades\Cache::rememberForever('categories.all', function () {
        return \App\Models\Category::orderBy('name')->get();
    });
@endphp

<header class="fixed top-0 left-0 w-full z-50 transition-all duration-500 py-6" id="main-header" 
        x-data="{ mobileOpen: false, hovered: null, activeMenu: '{{ $activeMenu }}' }">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        <div class="flex justify-between items-center bg-white/90 backdrop-blur-xl rounded-xl py-3 px-8 shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-gray-100/80">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span class="font-sans font-extrabold text-2xl text-primary tracking-tight">BPR KR</span>
            </a>

            <!-- Desktop Navigation Menu -->
            <nav class="hidden lg:block relative">
                <ul class="flex items-center gap-2">
                    <!-- Home -->
                    <li class="relative" @mouseenter="hovered = 'home'" @mouseleave="hovered = null">
                        <a href="{{ route('home') }}" 
                           class="relative flex items-center justify-center rounded-lg px-6 py-2.5 text-sm font-semibold transition-all duration-200"
                           :class="(activeMenu === 'home' && !hovered) || hovered === 'home' ? 'text-primary bg-primary/10' : 'text-gray-700 hover:text-primary hover:bg-gray-50'">
                            Home
                        </a>
                        <div x-show="activeMenu === 'home' || hovered === 'home'" 
                             x-transition:enter="transition-all duration-300 ease-out transform origin-center"
                             x-transition:enter-start="opacity-0 scale-x-0"
                             x-transition:enter-end="opacity-100 scale-x-100"
                             x-transition:leave="transition-all duration-200 ease-in transform origin-center"
                             x-transition:leave-start="opacity-100 scale-x-100"
                             x-transition:leave-end="opacity-0 scale-x-0"
                             class="absolute -bottom-1 left-4 right-4 h-1 bg-primary rounded-full shadow-[0_2px_8px_rgba(0,77,77,0.4)]"></div>
                    </li>

                    <!-- Tentang Kami (Dropdown) -->
                    <li class="relative" @mouseenter="hovered = 'tentang-kami'" @mouseleave="hovered = null">
                        <a href="{{ url('/#tentang-kami') }}" 
                           class="relative flex items-center justify-center gap-1.5 rounded-lg px-6 py-2.5 text-sm font-semibold transition-all duration-200"
                           :class="(activeMenu === 'tentang-kami' && !hovered) || hovered === 'tentang-kami' ? 'text-primary bg-primary/10' : 'text-gray-700 hover:text-primary hover:bg-gray-50'">
                            Tentang kami
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform duration-300" :class="{ 'rotate-180': hovered === 'tentang-kami' }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                        <div x-show="activeMenu === 'tentang-kami' || hovered === 'tentang-kami'" 
                             x-transition:enter="transition-all duration-300 ease-out transform origin-center"
                             x-transition:enter-start="opacity-0 scale-x-0"
                             x-transition:enter-end="opacity-100 scale-x-100"
                             x-transition:leave="transition-all duration-200 ease-in transform origin-center"
                             x-transition:leave-start="opacity-100 scale-x-100"
                             x-transition:leave-end="opacity-0 scale-x-0"
                             class="absolute -bottom-1 left-4 right-4 h-1 bg-primary rounded-full shadow-[0_2px_8px_rgba(0,77,77,0.4)]"></div>

                        <!-- Dropdown Menu -->
                        <div x-show="hovered === 'tentang-kami'" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                             class="absolute left-0 top-full mt-3 w-64 rounded-xl bg-white border border-gray-100 shadow-xl p-2 flex flex-col gap-0.5 z-50">
                            <a href="{{ url('/#tentang-kami') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded-lg transition-colors {{ request()->is('/') || request()->routeIs('home') ? '' : '' }}">Tentang Kami</a>
                            <a href="{{ url('/#pengurus') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded-lg transition-colors">Pengurus</a>
                            <a href="{{ route('branches.index') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded-lg transition-colors {{ request()->routeIs('branches.*') ? 'bg-primary/10 text-primary font-bold' : '' }}">Kantor Cabang</a>
                            <a href="{{ route('reports.index') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'bg-primary/10 text-primary font-bold' : '' }}">Laporan Keuangan</a>
                        </div>
                    </li>

                    <!-- Produk (Dropdown) -->
                    <li class="relative" @mouseenter="hovered = 'produk'" @mouseleave="hovered = null">
                        <button class="relative flex items-center justify-center gap-1.5 rounded-lg px-6 py-2.5 text-sm font-semibold transition-all duration-200"
                                :class="(activeMenu === 'produk' && !hovered) || hovered === 'produk' ? 'text-primary bg-primary/10' : 'text-gray-700 hover:text-primary hover:bg-gray-50'">
                            Produk
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform duration-300" :class="{ 'rotate-180': hovered === 'produk' }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="activeMenu === 'produk' || hovered === 'produk'" 
                             x-transition:enter="transition-all duration-300 ease-out transform origin-center"
                             x-transition:enter-start="opacity-0 scale-x-0"
                             x-transition:enter-end="opacity-100 scale-x-100"
                             x-transition:leave="transition-all duration-200 ease-in transform origin-center"
                             x-transition:leave-start="opacity-100 scale-x-100"
                             x-transition:leave-end="opacity-0 scale-x-0"
                             class="absolute -bottom-1 left-4 right-4 h-1 bg-primary rounded-full shadow-[0_2px_8px_rgba(0,77,77,0.4)]"></div>

                        <!-- Dropdown Menu -->
                        <div x-show="hovered === 'produk'" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                             class="absolute left-0 top-full mt-3 w-64 rounded-xl bg-white border border-gray-100 shadow-xl p-2 flex flex-col gap-0.5 z-50">
                            <a href="/produk/pinjaman" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded-lg transition-colors {{ request()->is('produk/pinjaman') ? 'bg-primary/10 text-primary font-bold' : '' }}">Pinjaman</a>
                            <a href="/produk/simpanan" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded-lg transition-colors {{ request()->is('produk/simpanan') ? 'bg-primary/10 text-primary font-bold' : '' }}">Simpanan</a>
                        </div>
                    </li>

                    <!-- Layanan -->
                    <li class="relative" @mouseenter="hovered = 'layanan'" @mouseleave="hovered = null">
                        <a href="{{ url('/#layanan') }}"
                           class="relative flex items-center justify-center rounded-lg px-6 py-2.5 text-sm font-semibold transition-all duration-200"
                           :class="(activeMenu === 'layanan' && !hovered) || hovered === 'layanan' ? 'text-primary bg-primary/10' : 'text-gray-700 hover:text-primary hover:bg-gray-50'">
                            Layanan
                        </a>
                        <div x-show="activeMenu === 'layanan' || hovered === 'layanan'"
                             x-transition:enter="transition-all duration-300 ease-out transform origin-center"
                             x-transition:enter-start="opacity-0 scale-x-0"
                             x-transition:enter-end="opacity-100 scale-x-100"
                             x-transition:leave="transition-all duration-200 ease-in transform origin-center"
                             x-transition:leave-start="opacity-100 scale-x-100"
                             x-transition:leave-end="opacity-0 scale-x-0"
                             class="absolute -bottom-1 left-4 right-4 h-1 bg-primary rounded-full shadow-[0_2px_8px_rgba(0,77,77,0.4)]"></div>
                    </li>

                    <!-- Simulasi -->
                    <li class="relative" @mouseenter="hovered = 'simulasi'" @mouseleave="hovered = null">
                        <a href="{{ route('layanan.simulasi-pinjaman') }}"
                           class="relative flex items-center justify-center rounded-lg px-6 py-2.5 text-sm font-semibold transition-all duration-200"
                           :class="(activeMenu === 'simulasi' && !hovered) || hovered === 'simulasi' ? 'text-primary bg-primary/10' : 'text-gray-700 hover:text-primary hover:bg-gray-50'">
                            Simulasi Pinjaman
                        </a>
                        <div x-show="activeMenu === 'simulasi' || hovered === 'simulasi'"
                             x-transition:enter="transition-all duration-300 ease-out transform origin-center"
                             x-transition:enter-start="opacity-0 scale-x-0"
                             x-transition:enter-end="opacity-100 scale-x-100"
                             x-transition:leave="transition-all duration-200 ease-in transform origin-center"
                             x-transition:leave-start="opacity-100 scale-x-100"
                             x-transition:leave-end="opacity-0 scale-x-0"
                             class="absolute -bottom-1 left-4 right-4 h-1 bg-primary rounded-full shadow-[0_2px_8px_rgba(0,77,77,0.4)]"></div>
                    </li>

                    <!-- Informasi -->
                    <li class="relative" @mouseenter="hovered = 'informasi'" @mouseleave="hovered = null">
                        <a href="{{ route('informasi.index') }}" 
                           class="relative flex items-center justify-center gap-1.5 rounded-lg px-6 py-2.5 text-sm font-semibold transition-all duration-200"
                           :class="(activeMenu === 'informasi' && !hovered) || hovered === 'informasi' ? 'text-primary bg-primary/10' : 'text-gray-700 hover:text-primary hover:bg-gray-50'">
                            Informasi
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform duration-300" :class="{ 'rotate-180': hovered === 'informasi' }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                        <div x-show="activeMenu === 'informasi' || hovered === 'informasi'" 
                             x-transition:enter="transition-all duration-300 ease-out transform origin-center"
                             x-transition:enter-start="opacity-0 scale-x-0"
                             x-transition:enter-end="opacity-100 scale-x-100"
                             x-transition:leave="transition-all duration-200 ease-in transform origin-center"
                             x-transition:leave-start="opacity-100 scale-x-100"
                             x-transition:leave-end="opacity-0 scale-x-0"
                             class="absolute -bottom-1 left-4 right-4 h-1 bg-primary rounded-full shadow-[0_2px_8px_rgba(0,77,77,0.4)]"></div>

                        <!-- Dropdown Menu -->
                        <div x-show="hovered === 'informasi'" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                             class="absolute left-0 top-full mt-3 w-64 rounded-xl bg-white border border-gray-100 shadow-xl p-2 flex flex-col gap-0.5 z-50">
                            @foreach($navCategories as $cat)
                                <a href="{{ route('news.category', $cat->slug) }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded-lg transition-colors {{ request()->is('informasi/kategori/' . $cat->slug) ? 'bg-primary/10 text-primary font-bold' : '' }}">{{ $cat->name }}</a>
                            @endforeach
                            <a href="{{ route('promotions.index') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded-lg transition-colors {{ request()->routeIs('promotions.*') ? 'bg-primary/10 text-primary font-bold' : '' }}">Promo</a>
                            <a href="{{ route('informasi.index') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded-lg transition-colors border-t border-gray-100 mt-1 pt-2 {{ request()->routeIs('informasi.index') ? 'bg-primary/10 text-primary font-bold' : '' }}">Pusat Informasi</a>
                        </div>
                    </li>
                </ul>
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
                <a href="{{ route('home') }}" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('home') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Home</a>
                <span class="px-4 pt-3 pb-1 text-xs font-bold text-gray-400">Tentang kami</span>
                <a href="{{ url('/#tentang-kami') }}" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors text-gray-600 hover:text-primary hover:bg-gray-50">Tentang Kami</a>
                <a href="{{ url('/#pengurus') }}" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors text-gray-600 hover:text-primary hover:bg-gray-50">Pengurus</a>
                <a href="{{ route('branches.index') }}" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('branches.*') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Kantor Cabang</a>
                <a href="{{ route('reports.index') }}" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Laporan Keuangan</a>
                <span class="px-4 pt-3 pb-1 text-xs font-bold text-gray-400">Produk</span>
                <a href="/produk/pinjaman" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->is('produk/pinjaman') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Pinjaman</a>
                <a href="/produk/simpanan" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->is('produk/simpanan') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Simpanan</a>
                <a href="{{ url('/#layanan') }}" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors mt-2 {{ request()->routeIs('layanan.*') && !request()->routeIs('layanan.simulasi-pinjaman') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-700 hover:text-primary hover:bg-gray-50' }}">Layanan</a>
                <a href="{{ route('layanan.simulasi-pinjaman') }}" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors mt-2 {{ request()->routeIs('layanan.simulasi-pinjaman') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-700 hover:text-primary hover:bg-gray-50' }}">Simulasi Pinjaman</a>
                <span class="px-4 pt-3 pb-1 text-xs font-bold text-gray-400">Informasi</span>
                @foreach($navCategories as $cat)
                    <a href="{{ route('news.category', $cat->slug) }}" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->is('informasi/kategori/' . $cat->slug) ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">{{ $cat->name }}</a>
                @endforeach
                <a href="{{ route('promotions.index') }}" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('promotions.*') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Promo</a>
                <a href="{{ route('informasi.index') }}" class="px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('informasi.index') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-700 hover:text-primary hover:bg-gray-50' }}">Pusat Informasi</a>
                <a href="{{ route('eform.create') }}" class="mt-3 bg-primary text-white px-6 md:px-7 py-3 rounded-lg font-sans text-sm font-bold shadow-md hover:bg-primary-container hover:-translate-y-0.5 transition-all duration-300 text-center">Buka Rekening</a>
            </nav>
        </div>
    </div>
</header>
