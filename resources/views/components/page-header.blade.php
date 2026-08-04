@props(['title', 'subtitle' => null, 'bgImage' => null, 'breadcrumb' => null])

<section class="relative text-white pt-32 pb-14 md:pt-40 md:pb-20 overflow-hidden premium-gradient">
    @if($bgImage)
        <div class="absolute inset-0 z-0">
            <img src="{{ $bgImage }}" alt="" class="w-full h-full object-cover opacity-35" loading="lazy">
            <div class="absolute inset-0 bg-primary-950/80 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-primary-950/95 via-primary-900/70 to-primary-950/40"></div>
        </div>
    @endif
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
        @if($breadcrumb)
            <div class="flex items-center flex-wrap gap-x-2 text-[13px] text-white/60 mb-4">
                @foreach ($breadcrumb as $crumb)
                    @if (!$loop->first)<span>/</span>@endif
                    @if (is_array($crumb) && !empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="hover:text-white transition-colors">{{ $crumb['label'] }}</a>
                    @else
                        <span class="{{ $loop->last ? 'text-white' : '' }}">{{ is_array($crumb) ? $crumb['label'] : $crumb }}</span>
                    @endif
                @endforeach
            </div>
        @endif
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-3 text-primary-100 max-w-2xl text-lg">{!! $subtitle !!}</p>
        @endif
    </div>
</section>
