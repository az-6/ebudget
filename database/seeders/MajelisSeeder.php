<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Majelis;

class MajelisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $majelis = [
            [
                'code' => 'MJL-001',
                'name' => 'Majelis Pendidikan',
                'description' => 'Majelis yang mengurus bidang pendidikan dan pembelajaran',
            ],
            [
                'code' => 'MJL-002',
                'name' => 'Majelis Sosial',
                'description' => 'Majelis yang mengurus bidang sosial dan kemasyarakatan',
            ],
            [
                'code' => 'MJL-003',
                'name' => 'Majelis Ekonomi',
                'description' => 'Majelis yang mengurus bidang ekonomi dan kewirausahaan',
            ],
            [
                'code' => 'MJL-004',
                'name' => 'Majelis Dakwah',
                'description' => 'Majelis yang mengurus bidang dakwah dan keagamaan',
            ],
            [
                'code' => 'MJL-005',
                'name' => 'Majelis Kesehatan',
                'description' => 'Majelis yang mengurus bidang kesehatan dan kesejahteraan',
            ],
        ];

        foreach ($majelis as $m) {
            Majelis::firstOrCreate(
                ['code' => $m['code']],
                [
                    'name' => $m['name'],
                    'description' => $m['description'],
                ]
            );
        }

        $this->command->info('Majelis seeded successfully!');
    }
}
