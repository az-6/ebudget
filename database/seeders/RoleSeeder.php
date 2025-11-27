<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'description' => 'Administrator sistem dengan akses penuh'
            ],
            [
                'name' => 'Pimpinan',
                'description' => 'Pimpinan organisasi yang menyetujui program dan pengajuan'
            ],
            [
                'name' => 'Admin Majelis',
                'description' => 'Administrator majelis yang mengelola program dan pengajuan'
            ],
            [
                'name' => 'Ketua Bidang',
                'description' => 'Ketua bidang yang memimpin majelis'
            ],
            [
                'name' => 'Anggota',
                'description' => 'Anggota majelis'
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                ['description' => $role['description']]
            );
        }

        $this->command->info('Roles seeded successfully!');
    }
}
