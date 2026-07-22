<x-layout.app>
    <section class="relative py-32 md:py-40 px-6 md:px-12 bg-surface-container-lowest min-h-[70vh] overflow-hidden">
        <!-- Premium Light Background Effects -->
        <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-primary/[0.04] rounded-full blur-[100px] -translate-y-1/4 translate-x-1/4 pointer-events-none z-0"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-secondary/[0.05] rounded-full blur-[100px] translate-y-1/3 -translate-x-1/4 pointer-events-none z-0"></div>
        
        <!-- Subtle Texture Overlay -->
        <div class="absolute inset-0 z-0 opacity-50" style="background-image: radial-gradient(circle at 2px 2px, rgba(0,0,0,0.03) 1px, transparent 0); background-size: 32px 32px;"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                <h2 class="font-sans text-3xl md:text-4xl font-bold text-on-background">Customer Services</h2>
                <p class="font-sans text-on-surface-variant leading-relaxed">Layanan prima dari BPR Kerta Raharja siap membantu segala kebutuhan informasi dan transaksi perbankan Anda.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <!-- Card 1: Hallo BKR -->
                <a href="tel:0225893334" class="bg-white p-10 rounded-2xl border border-outline-variant hover:border-primary transition-all duration-500 group block hover:-translate-y-1 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-16 h-16 rounded-2xl bg-surface-container flex items-center justify-center mb-10 group-hover:bg-primary transition-all duration-300">
                        <x-heroicon-o-phone class="w-7 h-7 text-primary group-hover:text-white transition-colors" stroke-width="1.5" />
                    </div>
                    <h4 class="font-sans text-xl font-bold mb-4 text-on-background">Hallo BKR</h4>
                    <p class="font-sans text-on-surface-variant leading-relaxed">Informasi lengkap dan solusi tentang keuangan anda</p>
                </a>

                <!-- Card 2: WhatsApp BKR -->
                <a href="https://api.whatsapp.com/send/?phone=6282119536338&text=%23Halo%20BPR%20KR&app_absent=0" target="_blank" class="bg-white p-10 rounded-2xl border border-outline-variant hover:border-primary transition-all duration-500 group block hover:-translate-y-1 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-16 h-16 rounded-2xl bg-surface-container flex items-center justify-center mb-10 group-hover:bg-primary transition-all duration-300">
                        <x-heroicon-o-chat-bubble-left-right class="w-7 h-7 text-primary group-hover:text-white transition-colors" stroke-width="1.5" />
                    </div>
                    <h4 class="font-sans text-xl font-bold mb-4 text-on-background">WhatsApp BKR</h4>
                    <p class="font-sans text-on-surface-variant leading-relaxed">Layanan bantuan perbankan cukup dengan chat</p>
                </a>

                <!-- Card 3: Simulasi Pinjaman -->
                <a href="{{ route('layanan.simulasi-pinjaman') }}" class="bg-white p-10 rounded-2xl border border-outline-variant hover:border-primary transition-all duration-500 group block hover:-translate-y-1 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-16 h-16 rounded-2xl bg-surface-container flex items-center justify-center mb-10 group-hover:bg-primary transition-all duration-300">
                        <x-heroicon-o-calculator class="w-7 h-7 text-primary group-hover:text-white transition-colors" stroke-width="1.5" />
                    </div>
                    <h4 class="font-sans text-xl font-bold mb-4 text-on-background">Simulasi Pinjaman</h4>
                    <p class="font-sans text-on-surface-variant leading-relaxed">Cara mudah untuk mengetahui pembayaran pinjaman anda</p>
                </a>

                <!-- Card 4: Jemput Dana -->
                <a href="{{ route('layanan.jemput-dana') }}" class="bg-white p-10 rounded-2xl border border-outline-variant hover:border-primary transition-all duration-500 group block hover:-translate-y-1 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="w-16 h-16 rounded-2xl bg-surface-container flex items-center justify-center mb-10 group-hover:bg-primary transition-all duration-300">
                        <x-heroicon-o-truck class="w-7 h-7 text-primary group-hover:text-white transition-colors" stroke-width="1.5" />
                    </div>
                    <h4 class="font-sans text-xl font-bold mb-4 text-on-background">Jemput Dana</h4>
                    <p class="font-sans text-on-surface-variant leading-relaxed">Layanan jemput dana untuk Anda yang super sibuk.</p>
                </a>

            </div>
        </div>
    </section>
</x-layout.app>
