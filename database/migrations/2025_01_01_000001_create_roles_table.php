<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        // Seed basic roles
        DB::table('roles')->insert([
            ['name' => 'Super Admin', 'description' => 'Administrator sistem penuh', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pimpinan', 'description' => 'Pimpinan / Approver', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ketua_Bidang', 'description' => 'Ketua bidang / Ketua majelis', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Admin_Majelis', 'description' => 'Admin majelis', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Anggota', 'description' => 'Anggota majelis', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
