<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinsiSeeder extends Seeder
{
    public function run(): void
    {
        $provinsi = [
            ['id' => 1, 'nama' => 'Aceh'],
            ['id' => 2, 'nama' => 'Sumatera Utara'],
            ['id' => 3, 'nama' => 'Sumatera Barat'],
            ['id' => 4, 'nama' => 'Riau'],
            ['id' => 5, 'nama' => 'Jambi'],
            ['id' => 6, 'nama' => 'Bengkulu'],
            ['id' => 7, 'nama' => 'Lampung'],
            ['id' => 8, 'nama' => 'Banten'],
            ['id' => 9, 'nama' => 'Jawa Barat'],
            ['id' => 10, 'nama' => 'Jawa Tengah'],
        ];

        foreach ($provinsi as $p) {
            DB::table('provinsi')->insert([
                'id' => $p['id'],
                'nama' => $p['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
