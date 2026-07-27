@props(['title', 'subtitle' => null, 'bgImage' => null])

<section class="relative text-white pt-32 pb-14 md:pt-40 md:pb-20 overflow-hidden premium-gradient">
    @if($bgImage)
        <div class="absolute inset-0 z-0">
            <img src="{{ $bgImage }}" alt="" class="w-full h-full object-cover opacity-35" loading="lazy">
            <div class="absolute inset-0 bg-primary-950/80 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-primary-950/95 via-primary-900/70 to-primary-950/40"></div>
        </div>
    @endif
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-3 text-primary-100 max-w-2xl text-lg">{!! $subtitle !!}</p>
        @endif
    </div>
</section>
