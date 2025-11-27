<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubmissionType;

class SubmissionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Pengajuan Kegiatan',
                'description' => 'Pengajuan dana untuk kegiatan rutin majelis',
            ],
            [
                'name' => 'Pengajuan Event',
                'description' => 'Pengajuan dana untuk event atau acara besar',
            ],
            [
                'name' => 'Pengajuan Operasional',
                'description' => 'Pengajuan dana untuk kebutuhan operasional majelis',
            ],
            [
                'name' => 'Pengajuan Darurat',
                'description' => 'Pengajuan dana untuk kebutuhan mendesak',
            ],
            [
                'name' => 'Pengajuan Bantuan',
                'description' => 'Pengajuan dana untuk bantuan sosial',
            ],
            [
                'name' => 'Pengajuan Pengadaan',
                'description' => 'Pengajuan dana untuk pengadaan barang/jasa',
            ],
        ];

        foreach ($types as $type) {
            SubmissionType::firstOrCreate(
                ['name' => $type['name']],
                ['description' => $type['description']]
            );
        }

        $this->command->info('Submission types seeded successfully!');
    }
}
