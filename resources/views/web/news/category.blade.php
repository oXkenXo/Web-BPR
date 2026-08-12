<x-layout.app>
    @php
        $position = match($category->slug) {
            'berita-ekonomi' => \App\Enums\BannerPosition::HEADER_BERITA_EKONOMI,
            'berita-publik' => \App\Enums\BannerPosition::HEADER_BERITA_PUBLIK,
            default => null,
        };
        $banner = $position ? app(\App\Services\BannerService::class)->getHeaderBanner($position) : null;
        $bgImage = ($banner && $banner->image_path) ? $banner->image_url : asset('images/news-header.webp');
    @endphp
    <x-page-header
        :title="$banner?->title ?: $category->name"
        :subtitle="$banner?->subtitle ?: 'Semua berita dan publikasi dalam kategori ' . $category->name . '.'"
        :bg-image="$bgImage"
    />

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($news->isEmpty())
                <p class="text-center text-gray-500 py-10">Belum ada berita yang dipublikasikan.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                    @foreach ($news as $item)
                        <div class="rounded-lg overflow-hidden shadow-lg border border-gray-100">
                            <div class="aspect-[4/3] relative overflow-hidden bg-gray-50">
                                <x-smart-image :path="$item->image_path" :src="$item->image_url" alt="{{ $item->title }}" img-class="object-cover transition-transform duration-700 ease-out-expo hover:scale-105" />
                            </div>
                            <div class="p-6">
                                @if ($item->published_at)
                                    <p class="text-xs text-gray-400 mb-2">{{ $item->published_at->translatedFormat('d F Y') }}</p>
                                @endif
                                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $item->title }}</h3>
                                <p class="text-sm text-gray-600 mb-4">{{ \App\Support\FormatHelper::excerpt($item->excerpt ?: $item->content, 100) }}</p>
                                <a href="{{ route('news.show', $item->slug) }}" class="text-primary-600 font-semibold text-sm">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{ $news->links() }}
            @endif
        </div>
    </section>
</x-layout.app>
