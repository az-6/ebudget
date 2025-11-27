<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\Workprogram;
use App\Models\Submission;
use App\Models\User;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get data
        $pimpinan = User::where('username', 'pimpinan')->first();
        
        $beasiswaWp = Workprogram::where('code', 'WP-2025-001')->first();
        $sosialWp = Workprogram::where('code', 'WP-2025-004')->first();
        $umkmWp = Workprogram::where('code', 'WP-2025-006')->first();
        
        $beasiswaSubmission = Submission::where('title', 'Pengajuan Dana Beasiswa Semester 1')->first();
        $sosialSubmission = Submission::where('title', 'Bantuan Sembako Warga')->first();

        $reports = [
            [
                'workprogram_id' => $beasiswaWp->id,
                'submission_id' => $beasiswaSubmission?->id,
                'title' => 'Laporan Penyaluran Beasiswa Tahap 1',
                'description' => 'Laporan penyaluran beasiswa untuk 10 pelajar tahap 1',
                'total_used' => 25000000,
                'report_date' => now()->subDays(5)->format('Y-m-d'),
                'status' => 'Disetujui',
                'approved_by' => $pimpinan->id,
                'approved_at' => now()->subDays(3),
            ],
            [
                'workprogram_id' => $sosialWp->id,
                'submission_id' => $sosialSubmission?->id,
                'title' => 'Laporan Distribusi Sembako',
                'description' => 'Laporan distribusi paket sembako kepada 50 keluarga',
                'total_used' => 20000000,
                'report_date' => now()->subDays(7)->format('Y-m-d'),
                'status' => 'Disetujui',
                'approved_by' => $pimpinan->id,
                'approved_at' => now()->subDays(6),
            ],
            [
                'workprogram_id' => $umkmWp->id,
                'title' => 'Laporan Pelatihan UMKM Batch 1',
                'description' => 'Laporan pelaksanaan pelatihan UMKM batch pertama',
                'total_used' => 8000000,
                'report_date' => now()->subDays(2)->format('Y-m-d'),
                'status' => 'Diajukan',
            ],
            [
                'workprogram_id' => $beasiswaWp->id,
                'title' => 'Laporan Monitoring Penerima Beasiswa',
                'description' => 'Laporan hasil monitoring prestasi penerima beasiswa',
                'total_used' => 2000000,
                'report_date' => now()->subDay()->format('Y-m-d'),
                'status' => 'Diajukan',
            ],
        ];

        foreach ($reports as $report) {
            Report::firstOrCreate(
                [
                    'workprogram_id' => $report['workprogram_id'],
                    'title' => $report['title'],
                ],
                $report
            );
        }

        $this->command->info('Reports seeded successfully!');
    }
}
