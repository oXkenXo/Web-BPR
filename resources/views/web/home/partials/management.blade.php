<!-- Team Section -->
<section id="pengurus" class="py-20 px-6 md:px-12 bg-primary-container relative overflow-hidden scroll-mt-32">
@php
    $imageMap = [
        'Drs. H. Idat Mustari Sutarya, S.H., M.H' => 'komisaris utama.png',
        'Firman Budiawan, S.H., M.H.' => 'komisaris independen.png',
        'H. Uya Mulyana, S.H.I.' => 'komisaris independen2.png',
        'Ir. H. Aep Hendar Cahyad, M.H' => 'Ir. H. Aep Hendar Cahyad, M.H.png',
        'Evi Yulianti, S.T.' => 'Evi Yulianti, S.T..png',
        'Roni Maryono, S.E.' => 'Roni Maryono, S.E..png'
    ];
@endphp
<!-- Abstract background elements -->
<div class="absolute inset-0 z-0">
    <img src="{{ asset('media/siluet.jpg') }}" alt="Siluet Kabupaten Bandung" class="w-full h-full object-cover opacity-60" loading="lazy">
    <div class="absolute inset-0 bg-primary-container/60 mix-blend-multiply"></div>
    <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:40px_40px] opacity-10"></div>
    <div class="absolute bottom-0 left-0 w-full h-1/3 bg-gradient-to-t from-primary-container to-transparent"></div>
</div>
<div class="max-w-7xl mx-auto relative z-10">
<div class="text-center mb-24 space-y-4">
<h2 class="font-sans text-3xl md:text-4xl font-bold text-white">Komisaris dan Dewan Direksi</h2>
<div class="h-1 w-20 bg-white/20 mx-auto rounded-full"></div>
</div>
<!-- Commissioners -->
@if ($komisaris->isNotEmpty())
<div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-24">
    @foreach ($komisaris as $person)
    <div class="bg-white/5 backdrop-blur-md rounded-2xl overflow-hidden group border border-white/10 transition-all duration-500">
        <div class="aspect-[4/5] relative overflow-hidden">
            <img class="w-full h-full object-cover object-top transition-transform duration-1000" alt="{{ $person->name }}" loading="lazy" src="{{ isset($imageMap[$person->name]) ? asset('media/' . $imageMap[$person->name]) : $person->image_url }}"/>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>
        <div class="p-8 text-center">
            <h4 class="font-sans text-lg font-bold text-white mb-2 leading-tight">{{ $person->name }}</h4>
            <p class="text-primary-fixed-dim text-xs font-bold ">{{ $person->position }}</p>
        </div>
    </div>
    @endforeach
</div>
@endif
<!-- Directors -->
@if ($direksi->isNotEmpty())
<div class="grid grid-cols-1 md:grid-cols-3 gap-10">
    @foreach ($direksi as $person)
    <div class="bg-white/5 backdrop-blur-md rounded-2xl overflow-hidden group border border-white/10 transition-all duration-500">
        <div class="aspect-[4/5] relative overflow-hidden">
            <img class="w-full h-full object-cover object-top transition-transform duration-1000" alt="{{ $person->name }}" loading="lazy" src="{{ isset($imageMap[$person->name]) ? asset('media/' . $imageMap[$person->name]) : $person->image_url }}"/>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>
        <div class="p-8 text-center">
            <h4 class="font-sans text-lg font-bold text-white mb-2 leading-tight">{{ $person->name }}</h4>
            <p class="text-primary-fixed-dim text-xs font-bold ">{{ $person->position }}</p>
        </div>
    </div>
    @endforeach
</div>
@endif
</div>
</section>
