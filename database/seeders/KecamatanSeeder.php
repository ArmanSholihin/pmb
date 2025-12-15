<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        $kecamatan = [
            ['kabupaten_kota_id'=>1,'nama'=>'Kecamatan Aceh Tengah'],
            ['kabupaten_kota_id'=>2,'nama'=>'Kecamatan Tapanuli Utara'],
            ['kabupaten_kota_id'=>3,'nama'=>'Kecamatan Bukittinggi'],
            ['kabupaten_kota_id'=>4,'nama'=>'Kecamatan Bangkinang'],
            ['kabupaten_kota_id'=>5,'nama'=>'Kecamatan Muara Bulian'],
            ['kabupaten_kota_id'=>6,'nama'=>'Kecamatan Curup'],
            ['kabupaten_kota_id'=>7,'nama'=>'Kecamatan Gunung Sugih'],
            ['kabupaten_kota_id'=>8,'nama'=>'Kecamatan Tigaraksa'],
            ['kabupaten_kota_id'=>9,'nama'=>'Kecamatan Soreang'],
            ['kabupaten_kota_id'=>10,'nama'=>'Kecamatan Semarang Tengah'],
        ];

        foreach($kecamatan as $k){
            DB::table('kecamatan')->insert([
                'kabupaten_kota_id'=>$k['kabupaten_kota_id'],
                'nama'=>$k['nama'],
                'created_at'=>now(),
                'updated_at'=>now()
            ]);
        }
    }
}
