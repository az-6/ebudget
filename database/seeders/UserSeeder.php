<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        $pimpinanRole = Role::where('name', 'Pimpinan')->first();
        $adminMajelisRole = Role::where('name', 'Admin Majelis')->first();
        $ketuaBidangRole = Role::where('name', 'Ketua Bidang')->first();
        $anggotaRole = Role::where('name', 'Anggota')->first();

        // Super Admin
        User::firstOrCreate(
            ['email' => 'superadmin@ebudget.com'],
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'password' => Hash::make('password'),
                'role_id' => $superAdminRole->id,
            ]
        );

        // Pimpinan
        User::firstOrCreate(
            ['email' => 'pimpinan@ebudget.com'],
            [
                'name' => 'Ahmad Pimpinan',
                'username' => 'pimpinan',
                'password' => Hash::make('password'),
                'role_id' => $pimpinanRole->id,
            ]
        );

        // Admin Majelis
        User::firstOrCreate(
            ['email' => 'admin1@ebudget.com'],
            [
                'name' => 'Budi Admin',
                'username' => 'admin1',
                'password' => Hash::make('password'),
                'role_id' => $adminMajelisRole->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin2@ebudget.com'],
            [
                'name' => 'Siti Admin',
                'username' => 'admin2',
                'password' => Hash::make('password'),
                'role_id' => $adminMajelisRole->id,
            ]
        );

        // Ketua Bidang
        User::firstOrCreate(
            ['email' => 'ketua1@ebudget.com'],
            [
                'name' => 'Dedi Ketua',
                'username' => 'ketua1',
                'password' => Hash::make('password'),
                'role_id' => $ketuaBidangRole->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'ketua2@ebudget.com'],
            [
                'name' => 'Rina Ketua',
                'username' => 'ketua2',
                'password' => Hash::make('password'),
                'role_id' => $ketuaBidangRole->id,
            ]
        );

        // Anggota
        User::firstOrCreate(
            ['email' => 'anggota1@ebudget.com'],
            [
                'name' => 'Eko Anggota',
                'username' => 'anggota1',
                'password' => Hash::make('password'),
                'role_id' => $anggotaRole->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'anggota2@ebudget.com'],
            [
                'name' => 'Fitri Anggota',
                'username' => 'anggota2',
                'password' => Hash::make('password'),
                'role_id' => $anggotaRole->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'anggota3@ebudget.com'],
            [
                'name' => 'Gina Anggota',
                'username' => 'anggota3',
                'password' => Hash::make('password'),
                'role_id' => $anggotaRole->id,
            ]
        );

        $this->command->info('Users seeded successfully!');
        $this->command->info('Default password for all users: password');
    }
}
