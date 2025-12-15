<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FakultasSeeder extends Seeder
{
    public function run(): void
    {
        $fakultas = [
            ['id' => 1, 'nama' => 'Kedokteran'],
            ['id' => 2, 'nama' => 'Kedokteran Gigi'],
            ['id' => 3, 'nama' => 'Ekonomi dan Bisnis'],
            ['id' => 4, 'nama' => 'Teknologi Informasi'],
            ['id' => 5, 'nama' => 'Hukum'],
            ['id' => 6, 'nama' => 'Psikologi'],
            ['id' => 7, 'nama' => 'Sekolah Pascasarjana'],
        ];

        foreach ($fakultas as $f) {
            DB::table('fakultas')->insert([
                'id' => $f['id'],
                'nama' => $f['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
