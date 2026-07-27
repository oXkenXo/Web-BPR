<x-layout.app>
    @php
        $isPinjaman = $type === 'pinjaman' || $type === 'loan';
        $title = $isPinjaman ? 'Pinjaman' : 'Simpanan';
        $subtitleText = $isPinjaman 
            ? 'Kembangkan bisnismu dengan pengajuan Pinjaman Multiguna dengan SUKU BUNGA bersaing, dan untuk kamu yang berpenghasilan tetap segera wujudkan mimpimu untuk mendapatkan kendaraan/rumah impianmu dengan Pinjaman Kredit Silantap. Ayo!!! tunggu apa lagi segera hubungi Customer Services Kami klik link WhatsApp Customer Care atau pada telp : (022) 589 3334.'
            : 'Dapatkan hadiah langsung tanpa diundi melalui Produk TABUNGAN atau DEPOSITO, semua simpanan anda dijamin oleh LPS (Lembaga Penjaminan Simpanan) dan SUKU BUNGA kami sangat bersaing. Ayo!!! tunggu apa lagi segera hubungi Customer Services Kami klik link WhatsApp Customer Care atau pada telp : (022) 589 3334.';
        
        $subtitle = str_replace(
            ['WhatsApp Customer Care', '(022) 589 3334'], 
            ['<a href="https://wa.me/628123456789" class="text-white font-bold underline hover:text-primary-200 transition">WhatsApp Customer Care</a>', '<a href="tel:0225893334" class="text-white font-bold underline hover:text-primary-200 transition">(022) 589 3334</a>'], 
            $subtitleText
        );
        
        $bgImage = $isPinjaman 
            ? 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1920&q=80'
            : 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1920&q=80';
    @endphp

    <x-page-header :title="$title" :subtitle="$subtitle" :bg-image="$bgImage" />

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($products->isEmpty())
                <p class="text-center text-gray-500 py-10">Belum ada produk tersedia untuk kategori ini.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <a href="{{ route('products.show', ['type' => $type, 'slug' => $product->slug]) }}"
                           class="group bg-white rounded-lg overflow-hidden border border-primary/10 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col hover:-translate-y-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            
                            <!-- Image Banner -->
                            <div class="relative overflow-hidden aspect-[4/3] bg-gray-100 flex justify-center items-center">
                                @php
                                    $defaultImages = [
                                        'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1563986768494-4dee2763ff3f?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1601597111158-2fceff292cdc?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1526304640581-d334cdbbf45e?auto=format&fit=crop&w=600&q=80'
                                    ];
                                    $imgSrc = $defaultImages[$product->id % 7];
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
                                <p class="text-sm text-gray-500 line-clamp-3 leading-relaxed">
                                    {{ \App\Support\FormatHelper::excerpt($product->description, 100) }}
                                </p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layout.app>
