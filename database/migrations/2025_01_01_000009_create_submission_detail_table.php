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
        Schema::create('submission_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('submission')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('item_name', 200);
            $table->string('unit', 50)->nullable();
            $table->integer('quantity')->default(1);
            $table->double('unit_price')->default(0);
            $table->double('total_price')->storedAs('quantity * unit_price');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('submission_id', 'idx_sd_submission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submission_detail');
    }
};
