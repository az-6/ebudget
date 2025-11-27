<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed in correct order due to foreign key constraints
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            MajelisSeeder::class,
            MajelisMemberSeeder::class,
            SubmissionTypeSeeder::class,
            WorkprogramSeeder::class,
            SubmissionSeeder::class,
            ReportSeeder::class,
        ]);

        $this->command->info('🎉 All seeders completed successfully!');
    }
}
