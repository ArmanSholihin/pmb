<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        $prodi = [
            
            ['fakultas_id' => 1, 'nama' => 'Kedokteran'],
            ['fakultas_id' => 1, 'nama' => 'Profesi Dokter'],
            ['fakultas_id' => 1, 'nama' => 'Spesialis Kedokteran Keluarga Layanan Primer'],
            ['fakultas_id' => 2, 'nama' => 'Kedokteran Gigi'],
            ['fakultas_id' => 2, 'nama' => 'Profesi Dokter Gigi'],
            ['fakultas_id' => 3, 'nama' => 'Manajemen'],
            ['fakultas_id' => 3, 'nama' => 'Akuntansi'],
            ['fakultas_id' => 4, 'nama' => 'Teknik Informatika'],
            ['fakultas_id' => 4, 'nama' => 'Perpustakaan dan Sains Informasi'],
            ['fakultas_id' => 5, 'nama' => 'Ilmu Hukum'],
            ['fakultas_id' => 6, 'nama' => 'Psikologi'],
            ['fakultas_id' => 7, 'nama' => 'Magister Manajemen'],
            ['fakultas_id' => 7, 'nama' => 'Magister Kenotariatan'],
            ['fakultas_id' => 7, 'nama' => 'Magister Sains Biomedis'],
            ['fakultas_id' => 7, 'nama' => 'Magister Administrasi Rumah Sakit'],
            ['fakultas_id' => 7, 'nama' => 'Doktor Sains Biomedis'],
        ];

        foreach ($prodi as $p) {
            DB::table('prodi')->insert([
                'fakultas_id' => $p['fakultas_id'],
                'nama' => $p['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
