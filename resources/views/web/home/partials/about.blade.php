<!-- About Section -->
<section id="tentang-kami" class="py-24 md:py-28 px-6 md:px-12 bg-surface-variant scroll-mt-32">
<div class="max-w-7xl mx-auto">
<div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
<div class="relative group">
<!-- Main Video Container -->
<div class="aspect-video rounded-lg overflow-hidden border border-primary-900/10 shadow-[0_20px_50px_rgb(0,0,0,0.08)] relative z-10 transition-transform duration-700 group-hover:-translate-y-2 bg-gray-100 flex items-center justify-center">
@if(!empty($companyProfile?->video_url))
<iframe class="w-full h-full" src="{{ $companyProfile->embed_video_url }}" title="Company Profile - BPR Kerta Raharja" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
@else
<div class="text-gray-400 text-sm">Tidak ada media yang ditampilkan</div>
@endif
</div>
<!-- Soft decorative glow (not a rigid box) -->
<div class="absolute inset-0 bg-primary/10 rounded-lg blur-2xl -z-10 translate-y-4 group-hover:translate-y-8 transition-transform duration-700"></div>
</div>
<div class="space-y-10">
<div class="space-y-6">
<h2 class="text-[36px] md:text-[44px] font-sans font-black text-on-background leading-[1.05] tracking-tight">{{ $companyProfile?->title ?? 'Tentang BPR Kerta Raharja' }}</h2>
<div class="font-sans text-lg text-on-surface-variant leading-relaxed space-y-5">
                            @if ($companyProfile)
                                {!! nl2br(e(str_replace('\n', "\n", $companyProfile->content))) !!}
                            @else
                                <p class="m-0 font-medium text-gray-700">Bank Perkreditan Rakyat terdepan sebagai lembaga intermediasi keuangan bagi umum dalam rangka meningkatkan taraf hidup masyarakat guna mendorong pertumbuhan perekonomian dan pembangunan di daerah Kabupaten Bandung.</p>
                                <p class="m-0 text-gray-500">Sebagai salah satu sumber Pendapatan Asli Daerah Kabupaten Bandung.</p>
                            @endif
                        </div>


</div>
<a href="{{ route('tentang-kami.index') }}" class="inline-block bg-primary text-white px-8 py-3.5 rounded-xl font-bold text-sm shadow-sm hover:bg-on-secondary-container hover:shadow-lg hover:-translate-y-1 transition-all duration-300 w-fit focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        Selengkapnya Tentang Kami
                    </a>
</div>
</div>
</div>
</section>
