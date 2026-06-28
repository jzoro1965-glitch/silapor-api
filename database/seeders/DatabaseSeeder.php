<?php

namespace Database\Seeders;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── 1. Buat akun per role ───────────────────────────────

        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@silapor.id'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('password'),
                'role'     => 'super_admin',
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@silapor.id'],
            [
                'name'     => 'Admin Silapor',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        $petugas = User::updateOrCreate(
            ['email' => 'petugas@silapor.id'],
            [
                'name'     => 'Petugas Lapangan',
                'password' => Hash::make('password'),
                'role'     => 'petugas',
            ]
        );

        $warga = User::updateOrCreate(
            ['email' => 'warga@silapor.id'],
            [
                'name'     => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role'     => 'warga',
            ]
        );

        // ─── 2. Buat sample laporan ──────────────────────────────

        // Laporan warga - pending (belum diproses)
        Laporan::updateOrCreate(
            ['judul' => 'Jalan Berlubang di RT 03'],
            [
                'user_id'    => $warga->id,
                'deskripsi'  => 'Terdapat lubang besar di Jalan Mawar RT 03 yang sudah cukup berbahaya bagi pengendara motor.',
                'kategori'   => 'Jalan',
                'status'     => 'pending',
            ]
        );

        // Laporan sudah diverifikasi & di-assign
        Laporan::updateOrCreate(
            ['judul' => 'Lampu Jalan Mati 3 Hari'],
            [
                'user_id'       => $warga->id,
                'petugas_id'    => $petugas->id,
                'deskripsi'     => 'Lampu PJU di depan SDN 01 sudah mati sejak 3 hari lalu, berbahaya saat malam.',
                'kategori'      => 'Lampu',
                'status'        => 'diverifikasi',
                'catatan_admin' => 'Sudah dikonfirmasi, segera ditangani.',
            ]
        );

        // Laporan sedang diproses
        Laporan::updateOrCreate(
            ['judul' => 'Tumpukan Sampah TPS Liar'],
            [
                'user_id'         => $warga->id,
                'petugas_id'      => $petugas->id,
                'deskripsi'       => 'Ada TPS liar di belakang pasar yang menimbulkan bau dan mengundang lalat.',
                'kategori'        => 'Sampah',
                'status'          => 'diproses',
                'catatan_admin'   => 'Diverifikasi, assign ke petugas kebersihan.',
                'catatan_petugas' => 'Sudah mulai pembersihan, perlu 2 hari lagi.',
            ]
        );

        // Laporan selesai
        Laporan::updateOrCreate(
            ['judul' => 'Saluran Air Tersumbat'],
            [
                'user_id'         => $warga->id,
                'petugas_id'      => $petugas->id,
                'deskripsi'       => 'Saluran drainase di Gang Kenari tersumbat sampah plastik.',
                'kategori'        => 'Air',
                'status'          => 'selesai',
                'catatan_admin'   => 'Sudah diverifikasi.',
                'catatan_petugas' => 'Saluran sudah dibersihkan dan lancar kembali.',
            ]
        );

        $this->command->info('✅ Seeder selesai! Akun tersedia:');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Super Admin', 'superadmin@silapor.id', 'password'],
                ['Admin',       'admin@silapor.id',       'password'],
                ['Petugas',     'petugas@silapor.id',     'password'],
                ['Warga',       'warga@silapor.id',       'password'],
            ]
        );
    }
}
