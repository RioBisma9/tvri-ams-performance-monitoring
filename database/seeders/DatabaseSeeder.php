<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data yang ada jika ada (opsional, karena kita akan menggunakan fresh migration)
        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 1. Seed divisi
        $divisions = [
            ['name' => 'Tata Usaha', 'code' => 'TU', 'description' => 'Divisi Tata Usaha', 'is_active' => true],
            ['name' => 'Program', 'code' => 'PROG', 'description' => 'Divisi Program', 'is_active' => true],
            ['name' => 'Berita', 'code' => 'NEWS', 'description' => 'Divisi Berita', 'is_active' => true],
            ['name' => 'Teknik', 'code' => 'TECH', 'description' => 'Divisi Teknik', 'is_active' => true],
            ['name' => 'Keuangan', 'code' => 'FIN', 'description' => 'Divisi Keuangan', 'is_active' => true],
            ['name' => 'Humasan', 'code' => 'HUMAS', 'description' => 'Divisi Hubungan Masyarakat', 'is_active' => true],
        ];

        foreach ($divisions as $division) {
            DB::table('divisions')->insert([
                'name' => $division['name'],
                'code' => $division['code'],
                'description' => $division['description'],
                'is_active' => $division['is_active'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Seed users
        // Dapatkan ID divisi untuk digunakan di user
        $beritaDivisionId = DB::table('divisions')->where('code', 'NEWS')->first()->id;
        $programDivisionId = DB::table('divisions')->where('code', 'PROG')->first()->id;

        $users = [
            [
                'name' => 'Admin TVRI',
                'email' => 'admin@tvrikalsel.test',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'division_id' => null,
            ],
            [
                'name' => 'Reporter Berita',
                'email' => 'staff.berita@tvrikalsel.test',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'division_id' => $beritaDivisionId,
            ],
            [
                'name' => 'Kameraman',
                'email' => 'staff.kamera@tvrikalsel.test',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'division_id' => $beritaDivisionId,
            ],
            [
                'name' => 'Editor Program',
                'email' => 'staff.editor@tvrikalsel.test',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'division_id' => $programDivisionId,
            ],
            [
                'name' => 'Pimpinan TVRI',
                'email' => 'viewer@tvrikalsel.test',
                'password' => Hash::make('password123'),
                'role' => 'viewer',
                'division_id' => null,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => $user['password'],
                'role' => $user['role'],
                'division_id' => $user['division_id'],
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        echo "Seeding berhasil!\n";
        echo "Login sebagai admin: admin@tvrikalsel.test / password123\n";
        echo "Login sebagai staff: staff.berita@tvrikalsel.test / password123\n";
        echo "Login sebagai viewer: viewer@tvrikalsel.test / password123\n";
    }
}