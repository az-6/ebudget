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
                'established_date' => '2020-01-15',
            ],
            [
                'code' => 'MJL-002',
                'name' => 'Majelis Sosial',
                'description' => 'Majelis yang mengurus bidang sosial dan kemasyarakatan',
                'established_date' => '2020-02-20',
            ],
            [
                'code' => 'MJL-003',
                'name' => 'Majelis Ekonomi',
                'description' => 'Majelis yang mengurus bidang ekonomi dan kewirausahaan',
                'established_date' => '2020-03-10',
            ],
            [
                'code' => 'MJL-004',
                'name' => 'Majelis Dakwah',
                'description' => 'Majelis yang mengurus bidang dakwah dan keagamaan',
                'established_date' => '2020-04-05',
            ],
            [
                'code' => 'MJL-005',
                'name' => 'Majelis Kesehatan',
                'description' => 'Majelis yang mengurus bidang kesehatan dan kesejahteraan',
                'established_date' => '2020-05-18',
            ],
        ];

        foreach ($majelis as $m) {
            Majelis::firstOrCreate(
                ['code' => $m['code']],
                [
                    'name' => $m['name'],
                    'description' => $m['description'],
                    'established_date' => $m['established_date'],
                ]
            );
        }

        $this->command->info('Majelis seeded successfully!');
    }
}
