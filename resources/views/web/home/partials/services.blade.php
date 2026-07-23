@php
    $serviceList = collect();
    $hardcodedLinks = [
        'atm cardless' => url('/#hero'),
        'jemput dana' => route('layanan.jemput-dana'),
        'customer services' => route('layanan.customer-services'),
        'customer service' => route('layanan.customer-services'),
        'jaringan cabang' => route('branches.index'),
    ];

    if ($services->isNotEmpty()) {
        $serviceList = $services->map(function($item) use ($hardcodedLinks) {
            $titleLower = strtolower(trim($item->title));
            $item->link = $hardcodedLinks[$titleLower] ?? '#';
            return $item;
        });
    } else {
        $serviceList = collect([
            (object) ['icon' => 'credit-card', 'title' => 'ATM Cardless', 'description' => 'Kami memberi solusi untuk Anda yang kesulitan dengan penyimpanan kartu ATM.', 'link' => url('/#hero')],
            (object) ['icon' => 'truck', 'title' => 'Jemput Dana', 'description' => 'Layanan jemput dana untuk Anda yang super sibuk.', 'link' => route('layanan.jemput-dana')],
            (object) ['icon' => 'chat-bubble-left-right', 'title' => 'Customer Services', 'description' => 'Memberikan layanan prima untuk debitur serta informasi dan layanan perbankan.', 'link' => route('layanan.customer-services')],
            (object) ['icon' => 'building-office-2', 'title' => 'Jaringan Cabang', 'description' => 'Kantor cabang kami tersebar di beberapa daerah Kabupaten Bandung.', 'link' => route('branches.index')],
        ]);
    }
@endphp
<!-- Services Grid -->
<section id="layanan" class="py-20 px-6 md:px-12 bg-gray-50/50 scroll-mt-20">
    <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-16 flex flex-col items-center">
            <h2 class="font-sans text-3xl md:text-4xl font-extrabold text-gray-900">Layanan Individu</h2>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            @foreach ($serviceList as $service)
            <a href="{{ $service->link ?? '#' }}" class="group bg-white p-8 rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-2xl hover:border-primary/40 transition-all duration-300 hover:-translate-y-2 block focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary relative overflow-hidden">
                
                <!-- Decorative background glow on hover -->
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-primary/5 rounded-full blur-2xl group-hover:bg-primary/10 transition-colors duration-500"></div>

                <div class="relative z-10 w-16 h-16 rounded-2xl bg-primary/5 flex items-center justify-center mb-8 group-hover:bg-primary transition-colors duration-300 shadow-sm">
                    @if (!empty($service->icon))
                        <x-dynamic-component :component="'heroicon-o-'.$service->icon" class="w-8 h-8 text-primary group-hover:text-white transition-colors" stroke-width="1.5" />
                    @else
                        <svg class="w-8 h-8 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><rect x="2" y="6" width="20" height="13" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    @endif
                </div>
                
                <h4 class="relative z-10 font-sans text-xl font-bold mb-3 text-gray-900 group-hover:text-primary transition-colors">{{ $service->title }}</h4>
                <p class="relative z-10 font-sans text-sm text-gray-600 leading-relaxed">{{ $service->description }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>
