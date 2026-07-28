<x-layout.app>
    <x-page-header :title="$news->title" :subtitle="$news->published_at?->translatedFormat('d F Y')" />

    <section class="py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @php
                $images = [];
                if (!empty($news->additional_images) && is_array($news->additional_images)) {
                    foreach ($news->additional_images as $additionalImage) {
                        $images[] = Storage::disk('public')->url($additionalImage);
                    }
                } elseif ($news->image_path) {
                    $images[] = $news->image_url;
                }
            @endphp

            @if(count($images) > 1)
                <!-- Swiper Slider -->
                <div class="swiper news-swiper mb-8 rounded-lg overflow-hidden relative">
                    <div class="swiper-wrapper">
                        @foreach($images as $img)
                            <div class="swiper-slide">
                                <img src="{{ $img }}" alt="{{ $news->title }}" class="w-full h-auto object-cover rounded-lg aspect-video">
                            </div>
                        @endforeach
                    </div>
                    <!-- Navigation Buttons -->
                    <div class="swiper-button-prev !text-white !bg-black/30 !p-6 !rounded-full"></div>
                    <div class="swiper-button-next !text-white !bg-black/30 !p-6 !rounded-full"></div>
                    <!-- Pagination -->
                    <div class="swiper-pagination"></div>
                </div>

                @push('styles')
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
                    <style>
                        .news-swiper {
                            --swiper-theme-color: #fff;
                        }
                    </style>
                @endpush

                @push('scripts')
                    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            new Swiper(".news-swiper", {
                                loop: true,
                                autoplay: {
                                    delay: 3000,
                                    disableOnInteraction: false,
                                },
                                navigation: {
                                    nextEl: ".swiper-button-next",
                                    prevEl: ".swiper-button-prev",
                                },
                                pagination: {
                                    el: ".swiper-pagination",
                                    clickable: true,
                                },
                            });
                        });
                    </script>
                @endpush
            @else
                <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="rounded-lg mb-8 w-full object-cover">
            @endif

            @if ($news->author)
                <p class="text-sm text-gray-500 mb-6">Oleh {{ $news->author->name }}</p>
            @endif

            <div class="prose max-w-none text-gray-600 leading-relaxed whitespace-pre-line">{{ $news->content }}</div>

            <a href="{{ route('news.index') }}" class="inline-block mt-10 text-primary-600 font-semibold text-sm">
                &larr; Kembali ke daftar berita
            </a>
        </div>
    </section>
</x-layout.app>
