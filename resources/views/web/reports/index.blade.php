<x-layout.app>
    <x-page-header title="Laporan Publikasi" subtitle="Laporan keuangan resmi PT. BPR Kerta Raharja (Perseroda)." />

    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($reports->isEmpty())
                <p class="text-center text-gray-500 py-10">Belum ada laporan publikasi tersedia.</p>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-700">
                            <thead class="bg-gray-100/80 border-b border-gray-200 text-gray-800 font-bold uppercase tracking-wider text-xs">
                                <tr>
                                    <th scope="col" class="px-6 py-5 w-16">#</th>
                                    <th scope="col" class="px-6 py-5">Nama File</th>
                                    <th scope="col" class="px-6 py-5 text-right">Ukuran File</th>
                                    <th scope="col" class="px-6 py-5 w-32 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach ($reports as $index => $report)
                                    <tr class="hover:bg-primary-50/50 transition-colors group">
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 font-medium">{{ $reports->firstItem() + $index }}</td>
                                        <td class="px-6 py-4">
                                            <p class="font-semibold text-gray-900 group-hover:text-primary-700 transition-colors">{{ $report->title }}</p>
                                            @if ($report->period)
                                                <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    {{ $report->period }} ({{ $report->year }})
                                                </p>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap text-gray-500 text-sm font-medium">{{ $report->file_size }}</td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            <a href="{{ Storage::disk('public')->url($report->pdf_path) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary/10 text-primary-700 hover:bg-primary hover:text-white rounded-lg font-semibold text-xs transition-all shadow-sm group-hover:shadow">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                </svg>
                                                Unduh
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-8">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </section>
</x-layout.app>
