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
        Schema::create('workprogram', function (Blueprint $table) {
            $table->id();
            $table->foreignId('majelis_id')->constrained('majelis')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('code', 50)->nullable()->unique();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->text('objective')->nullable();
            $table->double('budget')->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('implementation_date')->nullable();
            $table->enum('status', ['Draft', 'Submitted', 'Accepted', 'Declined'])->default('Draft');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index('majelis_id', 'idx_wp_majelis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workprogram');
    }
};
