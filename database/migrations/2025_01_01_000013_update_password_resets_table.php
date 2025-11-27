<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if password_resets table exists and needs updating
        if (Schema::hasTable('password_resets')) {
            Schema::table('password_resets', function (Blueprint $table) {
                if (!Schema::hasColumn('password_resets', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
            });

            // Ensure index exists
            Schema::table('password_resets', function (Blueprint $table) {
                $table->index('email', 'idx_pr_email');
            });
        } else {
            // Create table if it doesn't exist
            Schema::create('password_resets', function (Blueprint $table) {
                $table->string('email', 255);
                $table->string('token', 255);
                $table->timestamp('created_at')->nullable();

                $table->index('email', 'idx_pr_email');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to drop as it's a Laravel default table
    }
};
