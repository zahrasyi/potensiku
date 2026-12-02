<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nim')) {
                $table->string('nim', 25)->nullable()->unique()->after('email');
            }
            if (!Schema::hasColumn('users', 'prodi')) {
                $table->string('prodi', 100)->nullable()->after('nim');
            }
            if (!Schema::hasColumn('users', 'kampus')) {
                $table->string('kampus', 100)->nullable()->after('prodi');
            }
            if (!Schema::hasColumn('users', 'jenis_kelamin')) {
                $table->enum('jenis_kelamin', ['Putri', 'Putra'])->default('Putri')->after('kampus');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'mahasiswa'])->default('mahasiswa')->after('jenis_kelamin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nim', 'prodi', 'kampus', 'jenis_kelamin', 'role']);
        });
    }
};