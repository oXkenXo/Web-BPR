@props(['title', 'subtitle' => null, 'bgImage' => null])

<section class="relative text-white pt-32 pb-14 md:pt-40 md:pb-20 overflow-hidden {{ $bgImage ? '' : 'bg-primary-800' }}">
    @if($bgImage)
        <div class="absolute inset-0 bg-cover bg-center z-0" style="background-image: url('{{ $bgImage }}');"></div>
        <div class="absolute inset-0 bg-[#003333]/85 backdrop-blur-[2px] z-0"></div>
    @endif
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
        <h1 class="text-3xl md:text-4xl font-extrabold">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-2 text-gray-200 max-w-2xl">{{ $subtitle }}</p>
        @endif
    </div>
</section>
