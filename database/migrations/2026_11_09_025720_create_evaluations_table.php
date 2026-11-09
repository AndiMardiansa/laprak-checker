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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('total_score', 4, 2)->default(0);
            $table->decimal('final_score', 5, 2)->default(0)->index();
            $table->string('category', 50)->index();
            $table->text('conclusion')->nullable();
            $table->json('limitations')->nullable();
            $table->json('recommendations')->nullable();
            $table->json('raw_response')->nullable();
            $table->timestamps();

            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
