<x-layout.app>
    @php
        // Cek kategori produk berdasarkan enum
        $isPinjaman = $product->type === \App\Enums\ProductType::LOAN;
        $bgImage = $isPinjaman 
            ? 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1920&q=80'
            : 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1920&q=80';
            
        $imgSrc = $product->image_url;
    @endphp

    <x-page-header :title="$product->name" :subtitle="'Detail dan Informasi Lengkap mengenai ' . $product->name" :bg-image="$bgImage" />

    <section class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('products.index', ['type' => $product->type->slug()]) }}" class="inline-block text-base font-semibold text-primary-600 hover:text-primary-800 transition-colors mb-8 border-b border-primary-600/60 hover:border-primary-800 pb-0.5">
                Kembali ke {{ $isPinjaman ? 'Pinjaman' : 'Simpanan' }}
            </a>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10 items-start">
                <!-- Foto -->
                <div class="w-full flex">
                    <div class="relative w-full bg-white rounded-lg overflow-hidden border border-primary/10 shadow-sm group">
                        <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="w-full aspect-[4/3] object-cover object-top transition-transform duration-700 ease-out-expo group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary-900/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>
                </div>
                
                <!-- Informasi dibuat dll -->
                <div class="w-full flex">
                    <div class="bg-white rounded-lg border border-primary/10 shadow-sm p-8 flex flex-col w-full">
                        <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                        <hr class="border-gray-100 mb-6">
                        
                        <div class="space-y-4 text-[15px]">
                            <p><span class="font-bold text-gray-900">Kategori:</span> <span class="text-gray-500">{{ $isPinjaman ? 'Pinjaman' : 'Simpanan' }}</span></p>
                            <p><span class="font-bold text-gray-900">Dibuat oleh:</span> <span class="text-gray-500">{{ $product->author->name ?? 'Admin' }}</span></p>
                            <p><span class="font-bold text-gray-900">Tanggal:</span> <span class="text-gray-500">{{ $product->created_at->translatedFormat('d F, Y') }}</span></p>
                            <p class="break-all"><span class="font-bold text-gray-900">Informasi URL:</span> <a href="{{ request()->url() }}" class="text-primary-600 hover:text-primary-700 hover:underline transition-colors">{{ request()->path() }}</a></p>
                        </div>
                        
                        @php
                            $shareUrl = urlencode(request()->url());
                            $shareText = urlencode($product->name);
                        @endphp
                        <div class="mt-8 flex items-center gap-3">
                            <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener"
                               aria-label="Bagikan ke X"
                               class="w-9 h-9 rounded-full bg-gray-100 text-gray-600 hover:bg-black hover:text-white flex items-center justify-center transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865l8.873 11.633Z"/></svg>
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"
                               aria-label="Bagikan ke Facebook"
                               class="w-9 h-9 rounded-full bg-gray-100 text-gray-600 hover:bg-[#1877F2] hover:text-white flex items-center justify-center transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/></svg>
                            </a>
                            <a href="https://api.whatsapp.com/send?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
                               aria-label="Bagikan ke WhatsApp"
                               class="w-9 h-9 rounded-full bg-gray-100 text-gray-600 hover:bg-[#25D366] hover:text-white flex items-center justify-center transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/></svg>
                            </a>
                            <div x-data="{ copied: false }" class="relative">
                                <button type="button"
                                        @click="navigator.clipboard.writeText(@js(request()->url())); copied = true; setTimeout(() => copied = false, 2000)"
                                        aria-label="Salin link untuk dibagikan di Instagram"
                                        class="w-9 h-9 rounded-full bg-gray-100 text-gray-600 hover:bg-[#E4405F] hover:text-white flex items-center justify-center transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.036 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.487.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/></svg>
                                </button>
                                <div x-show="copied" x-cloak x-transition
                                     class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[220px] text-center bg-gray-900 text-white text-xs rounded-lg px-3 py-2 shadow-lg z-10">
                                    Link disalin — Instagram tidak bisa share otomatis, tempel manual di Story/DM
                                </div>
                            </div>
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
