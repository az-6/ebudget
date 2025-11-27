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
        Schema::create('majelis_member', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('majelis_id')->constrained('majelis')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('position', 100)->nullable();
            $table->date('joined_at')->nullable();
            $table->timestamps();

            $table->index('user_id', 'idx_mm_user');
            $table->index('majelis_id', 'idx_mm_majelis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('majelis_member');
    }
};
