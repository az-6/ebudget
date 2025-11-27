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
        Schema::create('report', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workprogram_id')->constrained('workprogram')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('submission_id')->nullable()->constrained('submission')->nullOnDelete()->cascadeOnUpdate();
            $table->string('title', 200)->nullable();
            $table->text('description')->nullable();
            $table->double('total_used')->default(0);
            $table->date('report_date')->nullable();
            $table->enum('status', ['Diajukan', 'Disetujui', 'Ditolak'])->default('Diajukan');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->dateTime('approved_at')->nullable();
            $table->timestamps();

            $table->index('workprogram_id', 'idx_report_wp');
            $table->index('submission_id', 'idx_report_submission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report');
    }
};
