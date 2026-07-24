<!-- About Section -->
<section id="tentang-kami" class="py-20 px-6 md:px-12 bg-surface-variant scroll-mt-32">
<div class="max-w-7xl mx-auto">
<div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
<div class="relative group">
<!-- Main Video Container -->
<div class="aspect-video rounded-3xl overflow-hidden shadow-[0_20px_50px_rgb(0,0,0,0.1)] relative z-10 border border-white/50 transition-transform duration-700 group-hover:-translate-y-2">
<iframe class="w-full h-full" src="https://www.youtube.com/embed/0CUS9SQvrV8" title="Company Profile - BPR Kerta Raharja" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
</div>
<!-- Soft decorative glow (not a rigid box) -->
<div class="absolute inset-0 bg-primary/10 rounded-3xl blur-2xl -z-10 translate-y-4 group-hover:translate-y-8 transition-transform duration-700"></div>
</div>
<div class="space-y-10">
<div class="space-y-6">
<h2 class="font-sans text-3xl md:text-4xl font-extrabold text-on-background leading-tight">{{ $companyProfile->title ?? 'Tentang BPR Kerta Raharja' }}</h2>
<div class="font-sans text-lg text-on-surface-variant leading-relaxed space-y-5 border-l-4 border-primary/30 pl-6 py-2">
                            @if ($companyProfile)
                                {!! nl2br(e($companyProfile->content)) !!}
                            @else
                                <p class="m-0 font-medium text-gray-700">Bank Perkreditan Rakyat terdepan sebagai lembaga intermediasi keuangan bagi umum dalam rangka meningkatkan taraf hidup masyarakat guna mendorong pertumbuhan perekonomian dan pembangunan di daerah Kabupaten Bandung.</p>
                                <p class="m-0 text-gray-500">Sebagai salah satu sumber Pendapatan Asli Daerah Kabupaten Bandung.</p>
                            @endif
                        </div>
</div>
<a href="{{ route('tentang-kami.index') }}" class="inline-block bg-primary text-white px-8 py-3.5 rounded-xl font-bold text-sm hover:bg-primary-container hover:shadow-lg hover:-translate-y-1 transition-all duration-300 w-fit focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        Selengkapnya Tentang Kami
                    </a>
</div>
</div>
</div>
</section>
