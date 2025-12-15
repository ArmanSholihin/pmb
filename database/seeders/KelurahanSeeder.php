<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelurahanSeeder extends Seeder
{
    public function run(): void
    {
        $kelurahan = [
            ['kecamatan_id'=>1,'nama'=>'Desa Aceh Tengah 1'],
            ['kecamatan_id'=>2,'nama'=>'Desa Tapanuli 1'],
            ['kecamatan_id'=>3,'nama'=>'Desa Bukittinggi 1'],
            ['kecamatan_id'=>4,'nama'=>'Desa Bangkinang 1'],
            ['kecamatan_id'=>5,'nama'=>'Desa Muara Bulian 1'],
            ['kecamatan_id'=>6,'nama'=>'Desa Curup 1'],
            ['kecamatan_id'=>7,'nama'=>'Desa Gunung Sugih 1'],
            ['kecamatan_id'=>8,'nama'=>'Desa Tigaraksa 1'],
            ['kecamatan_id'=>9,'nama'=>'Desa Soreang 1'],
            ['kecamatan_id'=>10,'nama'=>'Desa Semarang Tengah 1'],
        ];

        foreach($kelurahan as $k){
            DB::table('kelurahan')->insert([
                'kecamatan_id'=>$k['kecamatan_id'],
                'nama'=>$k['nama'],
                'created_at'=>now(),
                'updated_at'=>now()
            ]);
        }
    }
}
