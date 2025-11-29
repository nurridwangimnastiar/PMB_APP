<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Administrator Seeder
        // Menghindari duplikasi username
        if (!DB::table('administrators')->where('username', 'agim')->exists()) {
            DB::table('administrators')->insert([
                'NamaLengkap' => 'Agim Zulfiqar', // Tambahkan NamaLengkap
                'username' => 'agim',
                'password' => Hash::make('agim'), // Jangan lupa hash password!
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Semester Seeder
        if (!DB::table('semesters')->where('NamaSemester', 'Ganjil 2025/2026')->exists()) {
            DB::table('semesters')->insert([
                'NamaSemester' => 'Ganjil 2025/2026',
                'TanggalMulai' => '2025-09-01',
                'TanggalSelesai' => '2026-01-31',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // SistemPMB Seeder
        if (!DB::table('sistem_pmbs')->exists()) {
            DB::table('sistem_pmbs')->insert([
                'total_program_studi' => 10, // Contoh jumlah program studi
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // MahasiswaBaru Seeder (Contoh)
        // Pastikan AdministratorID dan SemesterID ada di database
        $administrator = DB::table('administrators')->first();
        $semester = DB::table('semesters')->first();

        if ($administrator && $semester) {
            if (!DB::table('mahasiswa_barus')->where('NIM', '250110001')->exists()) {
                DB::table('mahasiswa_barus')->insert([
                    'NIM' => '250110001',
                    'NamaLengkap' => 'Mochammad Agim Zulfiqar',
                    'TempatLahir' => 'Jakarta',
                    'TanggalLahir' => '2000-01-01',
                    'BiayaSemester' => 5000000, // Contoh biaya
                    'AdministratorID' => $administrator->AdministratorID, // Gunakan ID yang ada
                    'SemesterID' => $semester->SemesterID, // Gunakan ID yang ada
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if (!DB::table('mahasiswa_barus')->where('NIM', '250110002')->exists()) {
                DB::table('mahasiswa_barus')->insert([
                    'NIM' => '250110002',
                    'NamaLengkap' => 'Sandiaga Salahudin Uno',
                    'TempatLahir' => 'Gorontalo',
                    'TanggalLahir' => '1969-06-28',
                    'BiayaSemester' => 5000000, // Contoh biaya
                    'AdministratorID' => $administrator->AdministratorID, // Gunakan ID yang ada
                    'SemesterID' => $semester->SemesterID, // Gunakan ID yang ada
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}