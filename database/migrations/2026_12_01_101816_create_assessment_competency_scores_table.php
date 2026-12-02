<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_competency_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('assessments')->cascadeOnDelete();
            $table->foreignId('competency_id')->constrained('competencies')->cascadeOnDelete();
            $table->decimal('cf_gabungan', 5, 4);
            $table->decimal('persentase', 5, 2);
            $table->unsignedTinyInteger('peringkat')->default(1);
            $table->timestamps();

            $table->unique(['assessment_id', 'competency_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_competency_scores');
    }
};