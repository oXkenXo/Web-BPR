<x-layout.app>
    <x-page-header title="Promo & Penawaran" subtitle="Nikmati berbagai promo menarik dari kami." />

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($promotions->isEmpty())
                <p class="text-center text-gray-500 py-10">Belum ada promo yang sedang berjalan.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($promotions as $promo)
                        <div class="rounded-2xl overflow-hidden shadow-lg border border-gray-100">
                            <div class="h-40 bg-cover bg-center" style="background-image: url('{{ $promo->image_url }}')"></div>
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $promo->title }}</h3>
                                @if ($promo->start_date || $promo->end_date)
                                    <p class="text-sm text-gray-500 mb-4">
                                        Periode {{ optional($promo->start_date)->translatedFormat('d M Y') }}
                                        s/d {{ optional($promo->end_date)->translatedFormat('d M Y') }}
                                    </p>
                                @endif
                                <a href="{{ route('promotions.show', $promo->slug) }}" class="text-primary-600 font-semibold text-sm">
                                    Selengkapnya &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layout.app>
