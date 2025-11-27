<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MajelisMember;
use App\Models\Majelis;
use App\Models\User;

class MajelisMemberSeeder extends Seeder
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
        $dakwah = Majelis::where('code', 'MJL-004')->first();
        $kesehatan = Majelis::where('code', 'MJL-005')->first();

        // Get users
        $admin1 = User::where('username', 'admin1')->first();
        $admin2 = User::where('username', 'admin2')->first();
        $ketua1 = User::where('username', 'ketua1')->first();
        $ketua2 = User::where('username', 'ketua2')->first();
        $anggota1 = User::where('username', 'anggota1')->first();
        $anggota2 = User::where('username', 'anggota2')->first();
        $anggota3 = User::where('username', 'anggota3')->first();

        $members = [
            // Majelis Pendidikan
            [
                'majelis_id' => $pendidikan->id,
                'user_id' => $admin1->id,
                'position' => 'Admin',
                'joined_at' => now()->subMonths(6),
            ],
            [
                'majelis_id' => $pendidikan->id,
                'user_id' => $ketua1->id,
                'position' => 'Ketua',
                'joined_at' => now()->subMonths(6),
            ],
            [
                'majelis_id' => $pendidikan->id,
                'user_id' => $anggota1->id,
                'position' => 'Anggota',
                'joined_at' => now()->subMonths(5),
            ],
            [
                'majelis_id' => $pendidikan->id,
                'user_id' => $anggota2->id,
                'position' => 'Anggota',
                'joined_at' => now()->subMonths(4),
            ],

            // Majelis Sosial
            [
                'majelis_id' => $sosial->id,
                'user_id' => $admin2->id,
                'position' => 'Admin',
                'joined_at' => now()->subMonths(5),
            ],
            [
                'majelis_id' => $sosial->id,
                'user_id' => $ketua2->id,
                'position' => 'Ketua',
                'joined_at' => now()->subMonths(5),
            ],
            [
                'majelis_id' => $sosial->id,
                'user_id' => $anggota2->id,
                'position' => 'Anggota',
                'joined_at' => now()->subMonths(4),
            ],
            [
                'majelis_id' => $sosial->id,
                'user_id' => $anggota3->id,
                'position' => 'Anggota',
                'joined_at' => now()->subMonths(3),
            ],

            // Majelis Ekonomi
            [
                'majelis_id' => $ekonomi->id,
                'user_id' => $admin1->id,
                'position' => 'Admin',
                'joined_at' => now()->subMonths(4),
            ],
            [
                'majelis_id' => $ekonomi->id,
                'user_id' => $anggota1->id,
                'position' => 'Anggota',
                'joined_at' => now()->subMonths(3),
            ],
            [
                'majelis_id' => $ekonomi->id,
                'user_id' => $anggota3->id,
                'position' => 'Anggota',
                'joined_at' => now()->subMonths(2),
            ],
        ];

        foreach ($members as $member) {
            MajelisMember::firstOrCreate(
                [
                    'majelis_id' => $member['majelis_id'],
                    'user_id' => $member['user_id'],
                ],
                [
                    'position' => $member['position'],
                    'joined_at' => $member['joined_at'],
                ]
            );
        }

        $this->command->info('Majelis members seeded successfully!');
    }
}
