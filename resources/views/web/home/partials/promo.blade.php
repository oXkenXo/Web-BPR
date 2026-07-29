@if ($promotions->isNotEmpty())
<!-- Offers Section -->
<section class="bg-primary-50 px-6 py-24 md:px-12 md:py-28 relative overflow-hidden" id="promo">

    <div class="max-w-[1200px] mx-auto relative z-10">
        <!-- Section Header -->
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between mb-14">
            <div>
                <h2 class="text-[36px] md:text-[44px] font-sans font-black text-primary-900 m-0 max-w-xl leading-[1.05] tracking-tight">Penawaran &amp; Hadiah Terbaru</h2>
                <p class="text-gray-600 font-sans text-sm md:text-base mt-3 max-w-xl">
                    Nikmati kemudahan, keuntungan menarik, dan promo eksklusif khusus nasabah Bank Kerta Raharja.
                </p>
            </div>
            <a href="{{ route('promotions.index') }}"
               class="inline-flex items-center justify-center whitespace-nowrap bg-white border border-primary-900/15 text-primary-700 hover:bg-white hover:border-primary-900/30 px-6 py-2.5 rounded-xl font-bold text-sm transition-colors shrink-0 shadow-sm">
                Lihat semua promo
            </a>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($promotions as $index => $promo)
            @php $shareUrl = route('promotions.show', $promo->slug); @endphp
            <div class="group relative flex flex-col sm:flex-row bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100 transition-all duration-500 hover:shadow-lg hover:-translate-y-1">

                <a href="{{ $shareUrl }}" class="absolute inset-0 z-0 rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600" aria-label="{{ $promo->title }}"></a>

                <!-- Left: Image -->
                <div class="w-full sm:w-[40%] h-[200px] sm:h-auto relative overflow-hidden bg-gray-100 shrink-0">
                    <img class="w-full h-full object-contain p-6 transition-transform duration-700 ease-out-expo group-hover:scale-105"
                         alt="{{ $promo->title }}"
                         loading="lazy"
                         src="{{ asset('media/promo' . (($index % 2) + 1) . '.png') }}"/>
                </div>

                <!-- Right: Content -->
                <div class="flex flex-1 flex-col p-6 sm:p-8 justify-center">
                    @if ($promo->start_date || $promo->end_date)
                        <div class="flex items-center gap-1.5 text-gray-900 text-[13px] font-bold mb-2.5">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="2"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2"></path>
                            </svg>
                            <span>{{ optional($promo->start_date)->translatedFormat('d M Y') ?? 'Sekarang' }} &ndash; {{ optional($promo->end_date)->translatedFormat('d M Y') ?? 'Selesai' }}</span>
                        </div>
                    @endif

                    <h3 class="text-[20px] font-sans font-bold text-gray-900 m-0 line-clamp-2 leading-snug">{{ $promo->title }}</h3>
                    @if ($promo->description)
                        <p class="text-sm text-gray-600 mt-2 line-clamp-2 leading-relaxed">{{ \App\Support\FormatHelper::excerpt($promo->description, 100) }}</p>
                    @endif

                    <!-- Share -->
                    <div class="relative z-10 flex items-center gap-2 mt-4">
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($promo->title) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1.5 bg-gray-900 text-white px-4 py-2 rounded-full text-[13px] font-bold hover:bg-black transition-colors w-full sm:w-auto">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"></path></svg>
                            Post
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1.5 bg-[#1877F2] text-white px-4 py-2 rounded-full text-[13px] font-bold hover:bg-[#166fe0] transition-colors w-full sm:w-auto">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"></path></svg>
                            Bagikan
                        </a>
                    </div>
                    
                    <div class="mt-6 flex items-center text-[13px] text-gray-500 font-bold gap-1 group-hover:text-primary transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Selengkapnya
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
