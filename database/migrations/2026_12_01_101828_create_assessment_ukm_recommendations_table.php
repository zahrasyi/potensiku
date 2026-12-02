<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_ukm_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('assessments')->cascadeOnDelete();
            $table->foreignId('ukm_id')->constrained('ukms')->cascadeOnDelete();
            $table->decimal('skor_cf', 5, 4);
            $table->decimal('persentase_kecocokan', 5, 2);
            $table->unsignedTinyInteger('peringkat')->default(1);
            $table->timestamps();

            $table->unique(['assessment_id', 'ukm_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_ukm_recommendations');
    }
};