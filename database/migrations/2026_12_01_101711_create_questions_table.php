<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_domain_id')->constrained('question_domains')->cascadeOnDelete();
            $table->foreignId('competency_id')->nullable()->constrained('competencies')->nullOnDelete();
            $table->unsignedSmallInteger('nomor_urut')->default(1);
            $table->text('pertanyaan');
            $table->decimal('bobot_pakar', 4, 2)->default(0.85);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['question_domain_id', 'nomor_urut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};