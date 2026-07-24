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
    @endphp

    <x-page-header :title="$title" :subtitle="$subtitle" />

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($products->isEmpty())
                <p class="text-center text-gray-500 py-10">Belum ada produk tersedia untuk kategori ini.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <a href="{{ route('products.show', ['type' => $type, 'slug' => $product->slug]) }}"
                           class="group bg-white rounded-2xl overflow-hidden border border-primary-100 shadow-[0_8px_30px_rgb(0,61,61,0.08)] hover:shadow-[0_20px_45px_rgb(0,61,61,0.16)] hover:border-primary/40 transition-all duration-500 flex flex-col focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            
                            <!-- Image Banner -->
                            <div class="relative overflow-hidden aspect-[4/3] bg-gray-50 border-b border-gray-100 flex justify-center items-center">
                                @if ($product->image_path)
                                    <img class="w-full h-full object-contain p-4 transition-transform duration-500 group-hover:scale-105"
                                         alt="{{ $product->name }}"
                                         loading="lazy"
                                         src="{{ Storage::url($product->image_path) }}"/>
                                @else
                                    <div class="text-gray-300 font-medium">No Image</div>
                                @endif
                            </div>
            
                            <!-- Card Body -->
                            <div class="p-6 flex flex-col flex-1 items-center justify-center">
                                <h3 class="font-sans text-lg font-bold text-primary-900 group-hover:text-primary-600 transition-colors text-center line-clamp-2 leading-snug">
                                    {{ $product->name }}
                                </h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layout.app>
