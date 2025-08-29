<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    /**
     * Jalankan seeder database.
     *
     * @return void
     */
    public function run()
    {
        // Nonaktifkan pemeriksaan kunci asing sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Hapus data yang ada untuk menghindari duplikasi
        DB::table('staff')->truncate();

        // Buat data admin dengan password yang di-hash
        Staff::create([
            'name' => 'Admin Perpustakaan',
            'username' => 'admin',
            'password' => Hash::make('123'),
            'role' => 'Admin',
            'email' => 'admin@perpustakaan.com',
            'join_date' => now(),
        ]);

        // Buat data staff dengan password yang di-hash
        Staff::create([
            'name' => 'Staff Perpustakaan',
            'username' => 'staff',
            'password' => Hash::make('123'),
            'role' => 'Staff',
            'email' => 'staff@perpustakaan.com',
            'join_date' => now(),
        ]);

        // Aktifkan kembali pemeriksaan kunci asing
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
