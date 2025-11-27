<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Submission;
use App\Models\SubmissionType;
use App\Models\Workprogram;
use App\Models\Majelis;
use App\Models\User;

class SubmissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get data
        $pendidikan = Majelis::where('code', 'MJL-001')->first();
        $sosial = Majelis::where('code', 'MJL-002')->first();
        $pimpinan = User::where('username', 'pimpinan')->first();
        
        $kegiatanType = SubmissionType::where('name', 'Pengajuan Kegiatan')->first();
        $eventType = SubmissionType::where('name', 'Pengajuan Event')->first();
        $operasionalType = SubmissionType::where('name', 'Pengajuan Operasional')->first();
        
        $beasiswaWp = Workprogram::where('code', 'WP-2025-001')->first();
        $sosialWp = Workprogram::where('code', 'WP-2025-004')->first();

        $submissions = [
            [
                'majelis_id' => $pendidikan->id,
                'submission_type_id' => $kegiatanType->id,
                'workprogram_id' => $beasiswaWp->id,
                'title' => 'Pengajuan Dana Beasiswa Semester 1',
                'description' => 'Dana beasiswa untuk 10 pelajar semester 1 tahun 2025',
                'requested_amount' => 25000000,
                'status' => 'Diterima',
                'approved_by' => $pimpinan->id,
                'accepted_at' => now()->subDays(8),
            ],
            [
                'majelis_id' => $pendidikan->id,
                'submission_type_id' => $eventType->id,
                'workprogram_id' => $beasiswaWp->id,
                'title' => 'Pengajuan Dana Wisuda Penerima Beasiswa',
                'description' => 'Dana untuk acara wisuda penerima beasiswa',
                'requested_amount' => 15000000,
                'status' => 'Diproses',
            ],
            [
                'majelis_id' => $pendidikan->id,
                'submission_type_id' => $operasionalType->id,
                'title' => 'Pengajuan Dana Operasional Bulan Februari',
                'description' => 'Dana operasional untuk kegiatan rutin bulan Februari',
                'requested_amount' => 5000000,
                'status' => 'Diajukan',
            ],
            [
                'majelis_id' => $sosial->id,
                'submission_type_id' => $kegiatanType->id,
                'workprogram_id' => $sosialWp->id,
                'title' => 'Bantuan Sembako Warga',
                'description' => 'Dana untuk paket sembako bagi 50 keluarga',
                'requested_amount' => 20000000,
                'status' => 'Diterima',
                'approved_by' => $pimpinan->id,
                'accepted_at' => now()->subDays(12),
            ],
            [
                'majelis_id' => $sosial->id,
                'submission_type_id' => $eventType->id,
                'title' => 'Pengajuan Dana Buka Bersama',
                'description' => 'Dana untuk acara buka puasa bersama',
                'requested_amount' => 10000000,
                'status' => 'Diajukan',
            ],
        ];

        foreach ($submissions as $submission) {
            Submission::firstOrCreate(
                [
                    'majelis_id' => $submission['majelis_id'],
                    'title' => $submission['title'],
                ],
                $submission
            );
        }

        $this->command->info('Submissions seeded successfully!');
    }
}
