<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KabupatenKotaSeeder extends Seeder
{
    public function run(): void
    {
        $kabupatenKota = [
            ['provinsi_id'=>1,'nama'=>'Kabupaten Aceh Tengah'],
            ['provinsi_id'=>2,'nama'=>'Kabupaten Tapanuli'],
            ['provinsi_id'=>3,'nama'=>'Kabupaten Agam'],
            ['provinsi_id'=>4,'nama'=>'Kabupaten Kampar'],
            ['provinsi_id'=>5,'nama'=>'Kabupaten Batanghari'],
            ['provinsi_id'=>6,'nama'=>'Kabupaten Rejang Lebong'],
            ['provinsi_id'=>7,'nama'=>'Kabupaten Lampung Tengah'],
            ['provinsi_id'=>8,'nama'=>'Kabupaten Tangerang'],
            ['provinsi_id'=>9,'nama'=>'Kabupaten Bandung'],
            ['provinsi_id'=>10,'nama'=>'Kabupaten Semarang'],
        ];

        foreach($kabupatenKota as $k){
            DB::table('kabupaten_kota')->insert([
                'provinsi_id'=>$k['provinsi_id'],
                'nama'=>$k['nama'],
                'created_at'=>now(),
                'updated_at'=>now()
            ]);
        }
    }
}
