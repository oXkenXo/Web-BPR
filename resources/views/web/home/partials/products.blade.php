    @if ($featuredProducts->isNotEmpty())
        <section class="bg-white border-t border-gray-100 px-6 py-24 md:px-12 md:py-28">
            <div class="max-w-[1200px] mx-auto">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between mb-14">
                    <div>
                        <h2 class="text-[36px] md:text-[44px] font-sans font-black text-primary-900 m-0 max-w-xl leading-[1.05] tracking-tight">Pilihan simpanan &amp; pinjaman terpercaya</h2>
                    </div>
                    <a href="{{ route('products.index', 'simpanan') }}"
                       class="inline-flex items-center justify-center whitespace-nowrap bg-white border border-primary-900/15 text-primary-700 hover:bg-primary-50 hover:border-primary-900/30 px-6 py-2.5 rounded-xl font-bold text-sm transition-colors shrink-0">
                        Lihat semua produk
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredProducts as $product)
                        <a href="{{ route('products.show', [$product->type->slug(), $product->slug]) }}"
                           class="group bg-white rounded-lg overflow-hidden border border-primary/10 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col hover:-translate-y-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            
                            <!-- Image Banner -->
                            <div class="relative overflow-hidden aspect-[4/3] bg-gray-100 flex justify-center items-center">
                                @php
                                    $imgSrc = $product->image_url;
                                @endphp
                                <img class="w-full h-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-105"
                                     alt="{{ $product->name }}"
                                     loading="lazy"
                                     src="{{ $imgSrc }}"/>
                                <!-- Subtle Gradient Overlay on Hover -->
                                <div class="absolute inset-0 bg-gradient-to-t from-primary-900/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            </div>
            
                            <!-- Card Body -->
                            <div class="p-6 flex flex-col flex-1 bg-gradient-to-b from-white to-gray-50">
                                <h3 class="font-sans text-lg font-bold text-gray-900 group-hover:text-primary-600 transition-colors line-clamp-2 leading-snug mb-3">
                                    {{ $product->name }}
                                </h3>
                                @if($product->description)
                                <p class="text-sm text-gray-500 line-clamp-3 leading-relaxed m-0">
                                    {{ \App\Support\FormatHelper::excerpt($product->description, 100) }}
                                </p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
