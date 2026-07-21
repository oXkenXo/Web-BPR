    @if ($featuredProducts->isNotEmpty())
        <section class="bg-white border-t border-gray-100 px-6 py-24 md:px-12 md:py-28">
            <div class="max-w-[1200px] mx-auto">
                <div x-reveal class="flex flex-col gap-4 opacity-0 translate-y-6 transition-all duration-700 ease-out-expo sm:flex-row sm:items-end sm:justify-between mb-14">
                    <h2 class="text-[36px] font-sans font-extrabold text-primary-900 m-0 max-w-xl leading-[1.2]">Pilihan simpanan &amp; pinjaman terpercaya</h2>
                    <a href="{{ route('products.index', 'saving') }}"
                       class="inline-flex items-center gap-2 whitespace-nowrap text-primary-700 font-bold text-[15px] group hover:text-secondary-600 transition-colors">
                        Lihat semua produk
                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredProducts as $product)
                        <a href="{{ route('products.show', [$product->type->value, $product->slug]) }}"
                           x-reveal
                           class="group flex flex-col bg-white rounded-2xl overflow-hidden border border-gray-100 opacity-0 translate-y-6 shadow-md transition-all duration-500 ease-out-expo hover:shadow-xl hover:-translate-y-1.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
                           style="transition-delay: {{ $loop->index * 100 }}ms">
                            <div class="w-full h-[220px] overflow-hidden bg-gray-100">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-110">
                            </div>
                            <div class="flex flex-1 flex-col p-6 md:p-7">
                                <span class="inline-block w-fit rounded-full bg-primary-50 px-3.5 py-1.5 text-[12px] font-bold text-primary-600 border border-primary-100">
                                    {{ $product->type->label() }}
                                </span>
                                <h3 class="text-[18px] font-sans font-bold text-primary-900 m-0 mt-4 mb-2">{{ $product->name }}</h3>
                                <p class="text-[14px] leading-[1.6] text-gray-600 font-sans flex-1 line-clamp-2 m-0">{{ \App\Support\FormatHelper::excerpt($product->description, 90) }}</p>
                                <span class="bg-primary text-white px-5 py-2 w-fit rounded-xl font-bold text-[13px] shadow-sm flex items-center justify-center mt-5 group-hover:bg-[#005371] transition-colors">
                                    Cek Detail
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
