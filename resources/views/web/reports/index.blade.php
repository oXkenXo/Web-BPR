<x-layout.app>
    <x-page-header title="Laporan Publikasi" subtitle="Laporan keuangan resmi PT. BPR Kerta Raharja (Perseroda)." />

    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($reportsByYear->isEmpty())
                <p class="text-center text-gray-500 py-10">Belum ada laporan publikasi tersedia.</p>
            @else
                @foreach ($reportsByYear as $year => $reports)
                    <div class="mb-10">
                        <h2 class="text-xl font-bold text-primary-900 mb-4">{{ $year }}</h2>
                        <div class="space-y-3">
                            @foreach ($reports as $report)
                                <a href="{{ Storage::disk('public')->url($report->pdf_path) }}" target="_blank" rel="noopener"
                                   class="flex items-center justify-between bg-white border border-gray-100 rounded-xl px-6 py-4 shadow-sm hover:shadow-md transition">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $report->title }}</p>
                                        @if ($report->period)
                                            <p class="text-sm text-gray-500">{{ $report->period }}</p>
                                        @endif
                                    </div>
                                    <span class="text-primary-600 font-semibold text-sm">Unduh PDF &darr;</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>
</x-layout.app>
