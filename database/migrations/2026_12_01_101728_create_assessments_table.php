<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_sesi', 30)->unique();
            $table->enum('status', ['draft', 'menunggu_refleksi', 'selesai_lengkap'])->default('draft')->index();

            // Penanda penyelesaian 4 tahapan sesuai alur sistem
            $table->timestamp('penelusuran_completed_at')->nullable();
            $table->timestamp('refleksi_completed_at')->nullable();
            $table->timestamp('pengembangan_completed_at')->nullable();
            $table->timestamp('portofolio_completed_at')->nullable();

            // Ringkasan hasil dominan untuk akses cepat Dashboard & Riwayat
            $table->foreignId('minat_dominan_id')->nullable()->constrained('question_domains')->nullOnDelete();
            $table->foreignId('bakat_dominan_id')->nullable()->constrained('competencies')->nullOnDelete();
            $table->decimal('skor_cf_tertinggi', 5, 4)->nullable();
            $table->text('catatan_refleksi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};