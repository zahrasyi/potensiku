<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_domains', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['minat', 'bakat'])->index();
            $table->enum('tahap', ['penelusuran', 'refleksi', 'pengembangan', 'portofolio'])->index();
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->string('nama_domain', 180);
            $table->timestamps();

            $table->index(['jenis', 'tahap', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_domains');
    }
};