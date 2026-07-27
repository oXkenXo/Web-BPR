<x-layout.app>
    <x-page-header :title="$product->name" />

    <section class="py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 mb-10">
                <div class="md:col-span-7">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-auto object-cover shadow-sm">
                </div>
                
                <div class="md:col-span-5">
                    <div class="bg-gray-50/50 border border-gray-100 p-8 shadow-sm">
                        <h1 class="text-[1.4rem] text-gray-800 mb-5">{{ $product->name }}</h1>
                        <hr class="border-gray-200 mb-6">
                        
                        <div class="space-y-4 text-[15px]">
                            <p><span class="font-bold text-gray-800">Kategori:</span> <span class="text-gray-600">Berita terbaru</span></p>
                            <p><span class="font-bold text-gray-800">Dibuat oleh:</span> <span class="text-gray-600">Admin</span></p>
                            <p><span class="font-bold text-gray-800">Tanggal:</span> <span class="text-gray-600">25 Maret, 2022</span></p>
                            <p class="break-all"><span class="font-bold text-gray-800">Informasi URL:</span> <a href="{{ request()->url() }}" class="text-[#2196F3] hover:underline">{{ request()->path() }}</a></p>
                        </div>
                        
                        <div class="mt-6 flex items-center gap-2">
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($product->name) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-black text-white px-3 py-1 rounded-full font-bold text-[13px] hover:bg-gray-800 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865l8.873 11.633Z"/></svg>
                                Post
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-[#1877F2] text-white px-3 py-1 rounded-[4px] font-bold text-[13px] hover:bg-[#166fe5] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/></svg>
                                Bagikan 0
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <h2 class="text-2xl font-bold text-gray-800">{{ $product->name }}</h2>
                @if ($product->description)
                    <div class="text-gray-600 leading-relaxed prose max-w-none">{!! $product->description !!}</div>
                @endif
                @if ($product->features)
                    <div class="text-gray-600 leading-relaxed prose max-w-none">{!! $product->features !!}</div>
                @endif
                @if ($product->requirements)
                    <div class="text-gray-600 leading-relaxed prose max-w-none">{!! $product->requirements !!}</div>
                @endif
                @if ($product->terms)
                    <div class="text-gray-600 leading-relaxed prose max-w-none">{!! $product->terms !!}</div>
                @endif
            </div>
        </div>
    </section>
</x-layout.app>
