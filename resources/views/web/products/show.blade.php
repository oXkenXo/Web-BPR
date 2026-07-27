<x-layout.app>
    @php
        // Cek kategori produk berdasarkan enum
        $isPinjaman = $product->type === \App\Enums\ProductType::LOAN;
        $bgImage = $isPinjaman 
            ? 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1920&q=80'
            : 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1920&q=80';
            
        $defaultImages = [
            'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1563986768494-4dee2763ff3f?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1601597111158-2fceff292cdc?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1526304640581-d334cdbbf45e?auto=format&fit=crop&w=800&q=80'
        ];
        
        $hasRealImage = $product->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image_path);
        $imgSrc = $hasRealImage ? $product->image_url : $defaultImages[$product->id % 7];
    @endphp

    <x-page-header :title="$product->name" :subtitle="'Detail dan Informasi Lengkap mengenai ' . $product->name" :bg-image="$bgImage" />

    <section class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('products.index', ['type' => $isPinjaman ? 'pinjaman' : 'simpanan']) }}" class="inline-flex items-center gap-2 text-primary-600 hover:text-primary-700 font-semibold text-sm mb-6 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke daftar {{ $isPinjaman ? 'Pinjaman' : 'Simpanan' }}
            </a>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                <!-- Foto -->
                <div class="w-full flex">
                    <div class="relative w-full bg-white rounded-lg overflow-hidden border border-primary/10 shadow-sm group">
                        <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="w-full aspect-[4/3] md:aspect-auto md:h-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary-900/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>
                </div>
                
                <!-- Informasi dibuat dll -->
                <div class="w-full flex">
                    <div class="bg-white rounded-lg border border-primary/10 shadow-sm p-8 flex flex-col justify-center w-full">
                        <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                        <hr class="border-gray-100 mb-6">
                        
                        <div class="space-y-4 text-[15px]">
                            <p><span class="font-bold text-gray-900">Kategori:</span> <span class="text-gray-500">{{ $isPinjaman ? 'Pinjaman' : 'Simpanan' }}</span></p>
                            <p><span class="font-bold text-gray-900">Dibuat oleh:</span> <span class="text-gray-500">Admin</span></p>
                            <p class="break-all"><span class="font-bold text-gray-900">Informasi URL:</span> <a href="{{ request()->url() }}" class="text-primary-600 hover:text-primary-700 hover:underline transition-colors">{{ request()->path() }}</a></p>
                        </div>
                        
                        <div class="mt-8 flex items-center gap-3">
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($product->name) }}" target="_blank" class="inline-flex items-center justify-center gap-2 bg-gray-900 text-white px-5 py-2.5 rounded-lg font-bold text-sm hover:bg-gray-800 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865l8.873 11.633Z"/></svg>
                                Post
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="inline-flex items-center justify-center gap-2 bg-[#1877F2] text-white px-5 py-2.5 rounded-lg font-bold text-sm hover:bg-[#166fe5] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/></svg>
                                Bagikan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi lebih lengkap -->
            <div class="space-y-8 bg-white rounded-lg border border-primary/10 shadow-sm p-8">
                @if ($product->description)
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-3">Deskripsi</h2>
                        <div class="text-gray-500 leading-relaxed prose max-w-none prose-sm sm:prose-base prose-p:text-gray-500">{!! $product->description !!}</div>
                    </div>
                @endif
                @if ($product->features)
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-3">Keunggulan</h2>
                        <div class="text-gray-500 leading-relaxed prose max-w-none prose-sm sm:prose-base prose-p:text-gray-500">{!! $product->features !!}</div>
                    </div>
                @endif
                @if ($product->requirements)
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-3">Persyaratan</h2>
                        <div class="text-gray-500 leading-relaxed prose max-w-none prose-sm sm:prose-base prose-p:text-gray-500">{!! $product->requirements !!}</div>
                    </div>
                @endif
                @if ($product->terms)
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-3">Ketentuan</h2>
                        <div class="text-gray-500 leading-relaxed prose max-w-none prose-sm sm:prose-base prose-p:text-gray-500">{!! $product->terms !!}</div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layout.app>
