<?php

namespace Database\Seeders;

use App\Models\Ruang;
use App\Models\Gedung;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = env('UAS_ADMIN_PASSWORD');
        $readerPassword = env('UAS_READER_PASSWORD');

        if (! $adminPassword || ! $readerPassword) {
            throw new RuntimeException('Set UAS_ADMIN_PASSWORD and UAS_READER_PASSWORD in .env before seeding.');
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@salsadilla.test'],
            ['name' => 'Admin Fasilitas', 'password' => Hash::make($adminPassword), 'role' => 'admin']
        );
        $reader = User::updateOrCreate(
            ['email' => 'pembaca@salsadilla.test'],
            ['name' => 'Pengguna Pembaca', 'password' => Hash::make($readerPassword), 'role' => 'pembaca']
        );

        unset($admin, $reader);

        $akademik = Gedung::updateOrCreate(['nama' => 'Gedung Teknik']);
        $operasional = Gedung::updateOrCreate(['nama' => 'Gedung Rektorat']);

        Ruang::updateOrCreate(
            ['kode' => 'RG001'],
            ['nama' => 'Lab Komputer', 'gedung_id' => $akademik->id]
        );
        Ruang::updateOrCreate(
            ['kode' => 'RG002'],
            ['nama' => 'Ruang Seminar', 'gedung_id' => $operasional->id]
        );
    }
}
