@if ($promotions->isNotEmpty())
<!-- Offers Section -->
<section class="py-20 px-6 md:px-12 bg-gradient-to-b from-primary-50 via-primary-50/40 to-white relative overflow-hidden" id="promo">
    <!-- Decorative backgrounds -->
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-primary/15 blur-[110px] rounded-full -translate-y-1/3 -translate-x-1/4 pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-secondary/15 blur-[110px] rounded-full translate-y-1/3 translate-x-1/4 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6 relative z-10">
            <div class="max-w-2xl">
                <span class="text-primary font-extrabold text-sm tracking-wide block mb-3">Promo Bedaskeun</span>
                <h2 class="font-sans text-[32px] md:text-[40px] font-extrabold text-primary-900 leading-[1.15]">Penawaran &amp; Hadiah Terbaru</h2>
                <p class="text-gray-600 font-sans text-sm md:text-base mt-4">
                    Nikmati kemudahan, keuntungan menarik, dan promo eksklusif khusus nasabah Bank Kerta Raharja.
                </p>
            </div>
            
            <a href="{{ route('promotions.index') }}" class="inline-flex items-center justify-center bg-white border border-primary-100 text-primary-700 hover:text-primary-900 hover:bg-primary-50 px-6 py-3 rounded-xl font-bold text-sm transition-all duration-300 shadow-sm hover:shadow shrink-0">
                Lihat Semua Promo
            </a>
        </div>

        @php
            // Ensure there are 4 items for layout demonstration
            $displayPromotions = clone $promotions;
            if ($displayPromotions->count() < 4) {
                $needed = 4 - $displayPromotions->count();
                for ($i = 0; $i < $needed; $i++) {
                    $displayPromotions->push((object)[
                        'title' => 'Promo Spesial BPR KR ' . ($i + 1),
                        'slug' => '#',
                        'start_date' => now(),
                        'end_date' => now()->addDays(30),
                    ]);
                }
            }
        @endphp

        <!-- 4-Column Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
            @foreach ($displayPromotions as $index => $promo)
            <a href="{{ $promo->slug !== '#' ? route('promotions.show', $promo->slug) : '#' }}"
               class="group bg-white rounded-2xl overflow-hidden border border-primary-100 shadow-[0_8px_30px_rgb(0,61,61,0.08)] hover:shadow-[0_20px_45px_rgb(0,61,61,0.16)] hover:border-primary/40 transition-all duration-500 flex flex-col focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">

                <!-- Image Banner -->
                <div class="relative overflow-hidden aspect-[4/3] bg-gray-50 border-b border-gray-100">
                    <img class="w-full h-full object-contain p-4 transition-transform duration-500 group-hover:scale-105"
                         alt="{{ $promo->title }}"
                         loading="lazy"
                         src="{{ asset('media/promo' . (($index % 2) + 1) . '.png') }}"/>
                </div>

                <!-- Card Body -->
                <div class="p-6 flex flex-col flex-1">
                    <h3 class="font-sans text-lg font-bold text-primary-900 group-hover:text-primary-600 transition-colors line-clamp-2 leading-snug mb-3">
                        {{ $promo->title }}
                    </h3>

                    @if ($promo->start_date || $promo->end_date)
                        <div class="flex items-center gap-1.5 text-gray-500 text-xs font-medium mb-6">
                            <svg class="w-3.5 h-3.5 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>{{ optional($promo->start_date)->translatedFormat('d M Y') ?? 'Sekarang' }} &ndash; {{ optional($promo->end_date)->translatedFormat('d M Y') ?? 'Selesai' }}</span>
                        </div>
                    @else
                        <div class="mb-6"></div>
                    @endif

                    <!-- Card Footer (Button & Socials) -->
                    <div class="mt-auto pt-4 border-t border-gray-100 flex flex-col gap-4">
                        <span class="bg-primary text-white px-5 py-2 w-full rounded-xl font-bold text-[13px] shadow-sm flex items-center justify-center group-hover:bg-[#005371] transition-colors">
                            Cek Detail Promo
                        </span>
                        
                        <!-- Social Media Links (Dummy) -->
                        <div class="flex items-center justify-center gap-3">
                            <!-- Facebook -->
                            <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-primary hover:bg-primary-50 transition-colors cursor-pointer" onclick="event.preventDefault()">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"></path></svg>
                            </div>
                            <!-- X (Twitter) -->
                            <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-primary hover:bg-primary-50 transition-colors cursor-pointer" onclick="event.preventDefault()">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"></path></svg>
                            </div>
                            <!-- Instagram -->
                            <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-primary hover:bg-primary-50 transition-colors cursor-pointer" onclick="event.preventDefault()">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif
