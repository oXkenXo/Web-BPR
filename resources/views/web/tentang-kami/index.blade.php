<x-layout.app>
    <x-page-header title="Tentang Kami" subtitle="Mengenal lebih dekat PT. BPR Kerta Raharja (Perseroda)." />

    @include('web.home.partials.about')

    <section class="py-16 bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <a href="{{ route('tentang-kami.pengurus') }}" class="inline-block text-primary-600 font-semibold">
                Lihat Susunan Pengurus &rarr;
            </a>
        </div>
    </section>
</x-layout.app>
