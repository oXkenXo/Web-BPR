<x-layout.app>
    <x-page-header title="Informasi" subtitle="Pusat informasi seputar layanan dan publikasi kami." />

    <section class="py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <a href="{{ route('news.index') }}" class="bg-white rounded-2xl shadow p-6 border border-gray-100 hover:shadow-md transition">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Berita & Promo</h3>
                <p class="text-sm text-gray-600">Kabar terbaru seputar layanan dan kegiatan kami.</p>
            </a>
            <a href="{{ route('promotions.index') }}" class="bg-white rounded-2xl shadow p-6 border border-gray-100 hover:shadow-md transition">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Promo</h3>
                <p class="text-sm text-gray-600">Penawaran dan hadiah menarik yang sedang berjalan.</p>
            </a>
            <a href="{{ route('reports.index') }}" class="bg-white rounded-2xl shadow p-6 border border-gray-100 hover:shadow-md transition">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Laporan Publikasi</h3>
                <p class="text-sm text-gray-600">Laporan keuangan resmi perusahaan.</p>
            </a>
        </div>
    </section>
</x-layout.app>
