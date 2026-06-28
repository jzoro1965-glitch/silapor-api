<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            // petugas yang di-assign
            $table->foreignId('petugas_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('users')
                  ->nullOnDelete();

            // status lebih lengkap
            $table->dropColumn('status');
        });

        Schema::table('laporans', function (Blueprint $table) {
            $table->enum('status', ['pending', 'diverifikasi', 'ditolak', 'diproses', 'selesai'])
                  ->default('pending')
                  ->after('petugas_id');

            $table->text('catatan_admin')->nullable()->after('foto');   // keterangan verifikasi/tolak
            $table->text('catatan_petugas')->nullable()->after('catatan_admin'); // progress petugas
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropForeign(['petugas_id']);
            $table->dropColumn(['petugas_id', 'status', 'catatan_admin', 'catatan_petugas']);
        });

        Schema::table('laporans', function (Blueprint $table) {
            $table->enum('status', ['pending', 'proses', 'selesai'])->default('pending');
        });
    }
};
