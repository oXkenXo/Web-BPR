@php
    $serviceList = $services->isNotEmpty() ? $services : collect([
        (object) ['icon' => 'credit-card', 'title' => 'ATM Cardless', 'description' => 'Kami memberi solusi untuk Anda yang kesulitan dengan penyimpanan kartu ATM.', 'link' => url('/#hero')],
        (object) ['icon' => 'truck', 'title' => 'Jemput Dana', 'description' => 'Layanan jemput dana untuk Anda yang super sibuk.', 'link' => route('layanan.jemput-dana')],
        (object) ['icon' => 'chat-bubble-left-right', 'title' => 'Customer Services', 'description' => 'Memberikan layanan prima untuk debitur serta informasi dan layanan perbankan.', 'link' => route('layanan.customer-services')],
        (object) ['icon' => 'building-office-2', 'title' => 'Jaringan Cabang', 'description' => 'Kantor cabang kami tersebar di beberapa daerah Kabupaten Bandung.', 'link' => route('branches.index')],
    ]);
@endphp
<!-- Services Grid -->
<section id="layanan" class="py-20 px-6 md:px-12 bg-surface-container-low scroll-mt-20">
<div class="max-w-7xl mx-auto">
<div class="text-center max-w-3xl mx-auto mb-20 space-y-6">
<h2 class="font-sans text-3xl md:text-4xl font-bold text-on-background">Layanan Individu</h2>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    @foreach ($serviceList as $service)
    <a href="{{ $service->link ?? '#' }}" class="bg-white p-10 rounded-2xl border border-outline-variant hover:border-primary transition-all duration-500 group block hover:-translate-y-1 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
        <div class="w-16 h-16 rounded-2xl bg-surface-container flex items-center justify-center mb-10 group-hover:bg-primary transition-all duration-300">
            @if (!empty($service->icon))
                <x-dynamic-component :component="'heroicon-o-'.$service->icon" class="w-7 h-7 text-primary group-hover:text-white transition-colors" stroke-width="1.5" />
            @else
                <svg class="w-7 h-7 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><rect x="2" y="6" width="20" height="13" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            @endif
        </div>
        <h4 class="font-sans text-xl font-bold mb-4 text-on-background">{{ $service->title }}</h4>
        <p class="font-sans text-on-surface-variant leading-relaxed">{{ $service->description }}</p>
    </a>
    @endforeach
</div>
</div>
</section>
