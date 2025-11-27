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
        Schema::create('submission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('majelis_id')->constrained('majelis')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('submission_type_id')->constrained('submission_type')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('workprogram_id')->nullable()->constrained('workprogram')->nullOnDelete()->cascadeOnUpdate();
            $table->string('title', 200)->nullable();
            $table->text('description')->nullable();
            $table->double('requested_amount')->default(0);
            $table->enum('status', ['Diajukan', 'Diproses', 'Diterima', 'Ditolak'])->default('Diajukan');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->timestamps();

            $table->index('majelis_id', 'idx_sub_majelis');
            $table->index('submission_type_id', 'idx_sub_type');
            $table->index('workprogram_id', 'idx_sub_wp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submission');
    }
};
