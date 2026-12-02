<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competency_ukm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukm_id')->constrained('ukms')->cascadeOnDelete();
            $table->foreignId('competency_id')->constrained('competencies')->cascadeOnDelete();
            $table->decimal('bobot_pakar', 4, 2)->default(0.85);
            $table->timestamps();

            $table->unique(['ukm_id', 'competency_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competency_ukm');
    }
};