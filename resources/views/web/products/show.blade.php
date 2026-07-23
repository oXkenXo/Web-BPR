<x-layout.app>
    <x-page-header :title="$product->name" />

    <section class="py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="md:col-span-2 space-y-8">
                @if ($product->description)
                    <div>
                        <h2 class="text-xl font-bold text-primary-900 mb-2">Deskripsi</h2>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>
                @endif
                @if ($product->features)
                    <div>
                        <h2 class="text-xl font-bold text-primary-900 mb-2">Keunggulan</h2>
                        <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $product->features }}</p>
                    </div>
                @endif
                @if ($product->requirements)
                    <div>
                        <h2 class="text-xl font-bold text-primary-900 mb-2">Persyaratan</h2>
                        <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $product->requirements }}</p>
                    </div>
                @endif
                @if ($product->terms)
                    <div>
                        <h2 class="text-xl font-bold text-primary-900 mb-2">Ketentuan</h2>
                        <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $product->terms }}</p>
                    </div>
                @endif
            </div>

            <div>
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 sticky top-24">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-xl mb-4 w-full object-cover">
                    <a href="{{ route('eform.create', ['product_id' => $product->id]) }}" class="block text-center bg-secondary-500 hover:bg-secondary-400 text-primary-900 font-bold px-6 py-3 rounded-full transition">
                        Ajukan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout.app>
