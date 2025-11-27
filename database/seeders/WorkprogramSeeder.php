<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Workprogram;
use App\Models\Majelis;
use App\Models\User;

class WorkprogramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get majelis
        $pendidikan = Majelis::where('code', 'MJL-001')->first();
        $sosial = Majelis::where('code', 'MJL-002')->first();
        $ekonomi = Majelis::where('code', 'MJL-003')->first();

        // Get pimpinan
        $pimpinan = User::where('username', 'pimpinan')->first();

        $programs = [
            // Majelis Pendidikan
            [
                'majelis_id' => $pendidikan->id,
                'code' => 'WP-2025-001',
                'title' => 'Program Beasiswa Pendidikan',
                'description' => 'Program pemberian beasiswa untuk pelajar berprestasi',
                'objective' => 'Membantu pelajar berprestasi yang kurang mampu',
                'budget' => 50000000,
                'start_date' => '2025-02-01',
                'end_date' => '2025-12-31',
                'status' => 'Accepted',
                'approved_by' => $pimpinan->id,
                'approved_at' => now()->subDays(10),
            ],
            [
                'majelis_id' => $pendidikan->id,
                'code' => 'WP-2025-002',
                'title' => 'Pelatihan Guru Ngaji',
                'description' => 'Pelatihan untuk meningkatkan kompetensi guru ngaji',
                'objective' => 'Meningkatkan kualitas pengajaran Al-Quran',
                'budget' => 15000000,
                'start_date' => '2025-03-01',
                'end_date' => '2025-06-30',
                'status' => 'Submitted',
            ],
            [
                'majelis_id' => $pendidikan->id,
                'code' => 'WP-2025-003',
                'title' => 'Perpustakaan Digital',
                'description' => 'Pengembangan perpustakaan digital untuk majelis',
                'objective' => 'Menyediakan akses literatur digital',
                'budget' => 25000000,
                'start_date' => '2025-04-01',
                'end_date' => '2025-09-30',
                'status' => 'Draft',
            ],

            // Majelis Sosial
            [
                'majelis_id' => $sosial->id,
                'code' => 'WP-2025-004',
                'title' => 'Bantuan Sosial Warga',
                'description' => 'Program bantuan untuk warga kurang mampu',
                'objective' => 'Meringankan beban ekonomi warga',
                'budget' => 75000000,
                'start_date' => '2025-01-15',
                'end_date' => '2025-12-31',
                'status' => 'Accepted',
                'approved_by' => $pimpinan->id,
                'approved_at' => now()->subDays(15),
            ],
            [
                'majelis_id' => $sosial->id,
                'code' => 'WP-2025-005',
                'title' => 'Bakti Sosial Ramadhan',
                'description' => 'Kegiatan bakti sosial di bulan Ramadhan',
                'objective' => 'Berbagi dengan sesama di bulan suci',
                'budget' => 30000000,
                'start_date' => '2025-03-10',
                'end_date' => '2025-04-10',
                'status' => 'Submitted',
            ],

            // Majelis Ekonomi
            [
                'majelis_id' => $ekonomi->id,
                'code' => 'WP-2025-006',
                'title' => 'Pelatihan UMKM',
                'description' => 'Pelatihan kewirausahaan untuk UMKM',
                'objective' => 'Meningkatkan kapasitas pengusaha kecil',
                'budget' => 20000000,
                'start_date' => '2025-02-15',
                'end_date' => '2025-08-15',
                'status' => 'Accepted',
                'approved_by' => $pimpinan->id,
                'approved_at' => now()->subDays(5),
            ],
            [
                'majelis_id' => $ekonomi->id,
                'code' => 'WP-2025-007',
                'title' => 'Koperasi Syariah',
                'description' => 'Pembentukan koperasi syariah untuk anggota',
                'objective' => 'Memberikan akses permodalan syariah',
                'budget' => 100000000,
                'start_date' => '2025-03-01',
                'end_date' => '2025-12-31',
                'status' => 'Draft',
            ],
        ];

        foreach ($programs as $program) {
            Workprogram::firstOrCreate(
                ['code' => $program['code']],
                $program
            );
        }

        $this->command->info('Work programs seeded successfully!');
    }
}
