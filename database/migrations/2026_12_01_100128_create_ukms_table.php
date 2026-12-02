<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukms', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('slug', 140)->unique();
            $table->enum('kategori', ['Putri', 'Putra'])->index();
            $table->enum('olah', ['Olahpikir', 'Olahdzikir', 'Olahrasa', 'Olahraga'])->index();
            $table->string('gambar')->nullable(); // Path storage foto atau kode ilustrasi default
            $table->text('deskripsi');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukms');
    }
};