<x-layout.app>

    @php
        $banner = app(\App\Services\BannerService::class)->getHeaderBanner(\App\Enums\BannerPosition::HEADER_LAYANAN_CS);
        $bgImage = $banner && $banner->image_path ? $banner->image_url : null;
    @endphp
    <!-- Hero -->
    <section class="premium-gradient pt-32 md:pt-40 pb-20 md:pb-28 px-6 md:px-12 relative overflow-hidden">
        <!-- Background Image with Overlay (Gapura Soreang) -->
        <div class="absolute inset-0 z-0">
            @if($bgImage)
                <img src="{{ $bgImage }}" alt="Gapura Soreang" class="w-full h-full object-cover opacity-35" loading="lazy">
            @endif
            <div class="absolute inset-0 bg-primary-950/80 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-primary-950/95 via-primary-900/70 to-primary-950/40"></div>
        </div>

        <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-white/5 blur-[120px] rounded-full -translate-y-1/3 translate-x-1/3 pointer-events-none z-0"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-secondary/20 blur-[100px] rounded-full translate-y-1/3 -translate-x-1/4 pointer-events-none z-0"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <a href="{{ route('layanan.index') }}" class="inline-block text-sm font-bold text-white/60 hover:text-white transition-colors mb-10 border-b border-white/20 hover:border-white/60">
                Kembali ke Layanan
            </a>

            <div class="max-w-2xl">
                <h1 class="font-sans text-4xl md:text-5xl font-extrabold text-white leading-[1.1] mb-5">Customer Services</h1>
                <p class="text-white/75 leading-relaxed max-w-xl">
                    Layanan prima dari BPR Kerta Raharja siap membantu segala kebutuhan informasi dan transaksi perbankan Anda.
                </p>
            </div>
        </div>
    </section>

    <!-- Layanan Grid -->
    <section class="py-20 md:py-24 px-6 md:px-12 bg-gradient-to-b from-gray-50 via-white to-white relative overflow-hidden">
        <div class="absolute top-40 right-0 w-[550px] h-[550px] bg-primary/[0.05] blur-[110px] rounded-full translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[450px] h-[450px] bg-secondary/[0.06] blur-[100px] rounded-full -translate-x-1/3 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="mb-8 max-w-xl">
                <h2 class="font-sans text-2xl md:text-3xl font-extrabold text-gray-900">Pilih Layanan yang Anda Butuhkan</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <!-- Hallo BKR -->
                <a href="tel:0225893334" class="group bg-gradient-to-br from-white to-primary-50/60 p-8 rounded-[2rem] border border-primary-100 shadow-[0_8px_30px_rgb(0,61,61,0.06)] hover:shadow-[0_20px_45px_rgb(0,61,61,0.14)] transition-all duration-500 hover:-translate-y-1 block focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-14 h-14 rounded-lg bg-primary/10 flex items-center justify-center mb-8 group-hover:bg-primary transition-colors duration-300">
                        <x-heroicon-o-phone class="w-7 h-7 text-primary group-hover:text-white transition-colors" stroke-width="1.5" />
                    </div>
                    <h4 class="font-sans text-lg font-bold mb-2 text-gray-900">Hallo BKR</h4>
                    <p class="font-sans text-sm text-gray-600 leading-relaxed">Informasi lengkap dan solusi tentang keuangan Anda melalui telepon.</p>
                </a>

                <!-- WhatsApp BKR -->
                <a href="https://api.whatsapp.com/send/?phone=6282119536338&text=%23Halo%20BPR%20KR&app_absent=0" target="_blank" class="group bg-gradient-to-br from-white to-secondary-50/60 p-8 rounded-[2rem] border border-secondary-100 shadow-[0_8px_30px_rgb(0,102,137,0.06)] hover:shadow-[0_20px_45px_rgb(0,102,137,0.14)] transition-all duration-500 hover:-translate-y-1 block focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-14 h-14 rounded-lg bg-secondary/10 flex items-center justify-center mb-8 group-hover:bg-secondary transition-colors duration-300">
                        <x-heroicon-o-chat-bubble-left-right class="w-7 h-7 text-secondary group-hover:text-white transition-colors" stroke-width="1.5" />
                    </div>
                    <h4 class="font-sans text-lg font-bold mb-2 text-gray-900">WhatsApp BKR</h4>
                    <p class="font-sans text-sm text-gray-600 leading-relaxed">Layanan bantuan perbankan cukup dengan chat.</p>
                </a>

                <!-- Simulasi Pinjaman -->
                <a href="{{ route('layanan.simulasi-pinjaman') }}" class="group bg-gradient-to-br from-white to-primary-50/60 p-8 rounded-[2rem] border border-primary-100 shadow-[0_8px_30px_rgb(0,61,61,0.06)] hover:shadow-[0_20px_45px_rgb(0,61,61,0.14)] transition-all duration-500 hover:-translate-y-1 block focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-14 h-14 rounded-lg bg-primary/10 flex items-center justify-center mb-8 group-hover:bg-primary transition-colors duration-300">
                        <x-heroicon-o-calculator class="w-7 h-7 text-primary group-hover:text-white transition-colors" stroke-width="1.5" />
                    </div>
                    <h4 class="font-sans text-lg font-bold mb-2 text-gray-900">Simulasi Pinjaman</h4>
                    <p class="font-sans text-sm text-gray-600 leading-relaxed">Cara mudah untuk mengetahui estimasi angsuran pinjaman Anda.</p>
                </a>

                <!-- Jemput Dana -->
                <a href="{{ route('layanan.jemput-dana') }}" class="group bg-gradient-to-br from-white to-secondary-50/60 p-8 rounded-[2rem] border border-secondary-100 shadow-[0_8px_30px_rgb(0,102,137,0.06)] hover:shadow-[0_20px_45px_rgb(0,102,137,0.14)] transition-all duration-500 hover:-translate-y-1 block focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-14 h-14 rounded-lg bg-secondary/10 flex items-center justify-center mb-8 group-hover:bg-secondary transition-colors duration-300">
                        <x-heroicon-o-truck class="w-7 h-7 text-secondary group-hover:text-white transition-colors" stroke-width="1.5" />
                    </div>
                    <h4 class="font-sans text-lg font-bold mb-2 text-gray-900">Jemput Dana</h4>
                    <p class="font-sans text-sm text-gray-600 leading-relaxed">Layanan jemput dana untuk Anda yang super sibuk.</p>
                </a>
            </div>
        </div>
    </section>

    <!-- CTA: Kantor Cabang -->
    <section class="py-20 md:py-24 px-6 md:px-12 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="relative bg-primary rounded-[2rem] p-8 md:p-12 shadow-2xl overflow-hidden group">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-colors duration-700 pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-secondary/30 rounded-full blur-3xl group-hover:bg-secondary/40 transition-colors duration-700 pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8 text-white">
                    <div class="text-center md:text-left space-y-3">
                        <h4 class="text-2xl md:text-3xl font-bold font-sans">Kunjungi Kantor Cabang Terdekat</h4>
                        <p class="text-white/80 text-base max-w-lg">
                            Tim kami siap melayani Anda langsung di kantor cabang BPR Kerta Raharja terdekat.
                        </p>
                    </div>
                    <a href="{{ route('branches.index') }}" class="inline-flex items-center justify-center gap-3 bg-white text-primary px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-50 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 transform shrink-0">
                        <x-heroicon-s-map-pin class="w-5 h-5 text-secondary" />
                        Cari Kantor Cabang
                    </a>
                </div>
            </div>
        </div>
    </section>

</x-layout.app>
