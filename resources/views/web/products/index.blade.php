<x-layout.app>
    <x-page-header
        :title="$type === 'loan' ? 'Produk Pinjaman' : 'Produk Simpanan'"
        subtitle="Pilihan produk perbankan yang aman dan sesuai kebutuhan Anda."
    />

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($products->isEmpty())
                <p class="text-center text-gray-500 py-10">Belum ada produk tersedia untuk kategori ini.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                        <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm mb-4">{{ \App\Support\FormatHelper::excerpt($product->description, 120) }}</p>
                            <a href="{{ route('products.show', [$type, $product->slug]) }}" class="text-primary-600 font-semibold text-sm">
                                Pelajari Lebih Lanjut &rarr;
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layout.app>
