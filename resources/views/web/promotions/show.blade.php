<x-layout.app>
    <x-page-header :title="$promotion->title" />

    <section class="py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @php
                $images = [];
                if (!empty($promotion->additional_images) && is_array($promotion->additional_images)) {
                    foreach ($promotion->additional_images as $additionalImage) {
                        $images[] = Storage::disk('public')->url($additionalImage);
                    }
                } elseif ($promotion->image_path) {
                    $images[] = $promotion->image_url;
                }
            @endphp

            @if(count($images) > 1)
                <!-- Swiper Slider -->
                <div class="swiper promo-swiper mb-8 rounded-lg overflow-hidden relative">
                    <div class="swiper-wrapper">
                        @foreach($images as $img)
                            <div class="swiper-slide">
                                <img src="{{ $img }}" alt="{{ $promotion->title }}" class="w-full h-auto object-cover rounded-lg aspect-video">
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
                        .promo-swiper {
                            --swiper-theme-color: #fff;
                        }
                    </style>
                @endpush

                @push('scripts')
                    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            new Swiper(".promo-swiper", {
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
                <img src="{{ $promotion->image_url }}" alt="{{ $promotion->title }}" class="rounded-lg mb-8 w-full object-cover">
            @endif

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
