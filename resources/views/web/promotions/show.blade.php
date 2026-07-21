<x-layout.app>
    <x-page-header :title="$promotion->title" />

    <section class="py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <img src="{{ $promotion->image_url }}" alt="{{ $promotion->title }}" class="rounded-2xl mb-8 w-full object-cover">

            @if ($promotion->start_date || $promotion->end_date)
                <p class="text-sm text-gray-500 mb-6">
                    Periode {{ optional($promotion->start_date)->translatedFormat('d M Y') }}
                    s/d {{ optional($promotion->end_date)->translatedFormat('d M Y') }}
                </p>
            @endif

            <div class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $promotion->description }}</div>

            <a href="{{ route('promotions.index') }}" class="inline-block mt-10 text-primary-600 font-semibold text-sm">
                &larr; Kembali ke daftar promo
            </a>
        </div>
    </section>
</x-layout.app>
