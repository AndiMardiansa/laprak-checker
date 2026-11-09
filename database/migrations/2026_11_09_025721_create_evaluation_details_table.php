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
        Schema::create('evaluation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_id')->constrained()->cascadeOnDelete();
            $table->string('criterion_key', 50)->index();
            $table->string('criterion_name');
            $table->unsignedTinyInteger('score')->default(0);
            $table->text('findings')->nullable();
            $table->json('evidence')->nullable();
            $table->text('weaknesses')->nullable();
            $table->timestamps();

            $table->unique(['evaluation_id', 'criterion_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_details');
    }
};
