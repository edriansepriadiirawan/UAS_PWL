<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Peralatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin Lab',
            'email' => 'admin@lab.com',
            'password' => Hash::make('password'),
            'peran' => 'admin',
        ]);

        // Anggota user
        User::create([
            'name' => 'Anggota Lab',
            'email' => 'anggota@lab.com',
            'password' => Hash::make('password'),
            'peran' => 'anggota',
        ]);

        // Sample peralatan
        Peralatan::create([
            'kode_alat' => 'LAB-001',
            'nama_alat' => 'Mikroskop Optik',
            'kategori' => 'Mikroskopi',
            'stok' => 5,
            'kondisi' => 'baik',
        ]);

        Peralatan::create([
            'kode_alat' => 'LAB-002',
            'nama_alat' => 'Sentrifus',
            'kategori' => 'Sentrifugasi',
            'stok' => 3,
            'kondisi' => 'baik',
        ]);

        Peralatan::create([
            'kode_alat' => 'LAB-003',
            'nama_alat' => 'pH Meter',
            'kategori' => 'Elektrokimia',
            'stok' => 4,
            'kondisi' => 'baik',
        ]);

        Peralatan::create([
            'kode_alat' => 'LAB-004',
            'nama_alat' => 'Spektrofotometer',
            'kategori' => 'Spektroskopi',
            'stok' => 2,
            'kondisi' => 'rusak_ringan',
        ]);

        Peralatan::create([
            'kode_alat' => 'LAB-005',
            'nama_alat' => 'Analytical Balance',
            'kategori' => 'Pengukuran Massa',
            'stok' => 3,
            'kondisi' => 'baik',
        ]);
    }
}
