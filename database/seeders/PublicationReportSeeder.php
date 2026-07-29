<?php

namespace Database\Seeders;

use App\Models\PublicationReport;
use Illuminate\Database\Seeder;

class PublicationReportSeeder extends Seeder
{
    public function run(): void
    {
        $reports = [
            ['title' => 'Laporan Keuangan Q1 2024', 'year' => 2024, 'period' => 'Q1', 'pdf_path' => 'reports/q1-2024.pdf', 'published_at' => now()],
            ['title' => 'Laporan Keuangan Q2 2024', 'year' => 2024, 'period' => 'Q2', 'pdf_path' => 'reports/q2-2024.pdf', 'published_at' => now()],
            ['title' => 'Laporan Keuangan Tahunan 2023', 'year' => 2023, 'period' => 'Tahunan', 'pdf_path' => 'reports/tahunan-2023.pdf', 'published_at' => now()->subYear()],
            ['title' => 'Laporan Keuangan Tahunan 2022', 'year' => 2022, 'period' => 'Tahunan', 'pdf_path' => 'reports/tahunan-2022.pdf', 'published_at' => now()->subYears(2)],
        ];

        foreach ($reports as $report) {
            PublicationReport::updateOrCreate(
                ['title' => $report['title']],
                $report
            );
        }
    }
}
