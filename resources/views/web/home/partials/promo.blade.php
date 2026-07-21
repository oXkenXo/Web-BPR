@if ($promotions->isNotEmpty())
<!-- Offers Section -->
<section class="py-20 px-6 md:px-12 bg-surface-container-low">
<div class="max-w-7xl mx-auto">
<div class="text-center mb-16 md:mb-20 max-w-2xl mx-auto">
<span class="text-primary font-bold text-sm mb-3 block">Promo Bedaskeun</span>
<h2 class="font-sans text-3xl md:text-4xl font-extrabold text-on-background leading-tight">Penawaran &amp; Hadiah Terbaru</h2>
</div>
<div class="grid md:grid-cols-2 gap-8 lg:gap-12">
    @foreach ($promotions as $index => $promo)
    <a href="{{ route('promotions.show', $promo->slug) }}" class="bg-white rounded-3xl overflow-hidden group shadow-xl shadow-black/5 hover:shadow-2xl hover:shadow-black/10 transition-all duration-500 flex flex-col focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
        <div class="relative overflow-hidden aspect-[16/10]">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="{{ $promo->title }}" loading="lazy" src="{{ asset('media/promo' . ($index + 1) . '.png') }}"/>
<div class="absolute top-6 right-6 bg-white/90 backdrop-blur-md px-4 py-2 rounded-full text-xs font-bold text-primary shadow-sm">Waktu Terbatas</div>
</div>
        <div class="p-8 md:p-10 flex flex-col flex-1">
            <h3 class="font-sans text-2xl font-bold text-on-background mb-4 group-hover:text-primary transition-colors">{{ $promo->title }}</h3>
            @if ($promo->start_date || $promo->end_date)
                <p class="text-on-surface-variant font-sans text-sm md:text-base mb-8 leading-relaxed">
                    Periode {{ optional($promo->start_date)->translatedFormat('d M Y') ?? 'Sekarang' }} &ndash; {{ optional($promo->end_date)->translatedFormat('d M Y') ?? 'Selesai' }}
                </p>
            @else
                <div class="mb-8"></div>
            @endif
            
            <div class="mt-auto">
                <span class="inline-flex items-center gap-2 text-primary font-bold text-sm md:text-base group-hover:text-primary-fixed transition-colors">
                    Cek Detail Promo
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </span>
            </div>
        </div>
    </a>
    @endforeach
</div>
</div>
</section>
@endif
