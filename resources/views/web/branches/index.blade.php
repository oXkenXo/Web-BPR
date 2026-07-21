<x-layout.app>
    <x-page-header title="Jaringan Kantor Cabang" subtitle="Kunjungi kantor kami yang tersebar di berbagai wilayah." />

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($branches->isEmpty())
                <p class="text-center text-gray-500 py-10">Data kantor cabang belum tersedia.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($branches as $branch)
                        <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
                            <span class="inline-block text-xs font-semibold uppercase tracking-wide text-secondary-600 mb-2">{{ $branch->type }}</span>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $branch->name }}</h3>
                            <p class="text-sm text-gray-600 mb-3">{{ $branch->address }}</p>
                            <div class="text-sm text-gray-500 space-y-1">
                                @if ($branch->phone)
                                    <p>{{ $branch->phone }}</p>
                                @endif
                                @if ($branch->email)
                                    <p>{{ $branch->email }}</p>
                                @endif
                            </div>
                            @if ($branch->map_url)
                                <a href="{{ $branch->map_url }}" target="_blank" rel="noopener" class="inline-block mt-4 text-primary-600 font-semibold text-sm">
                                    Lihat di Peta &rarr;
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layout.app>
