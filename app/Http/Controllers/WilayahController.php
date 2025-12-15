<?php

namespace App\Http\Controllers;

use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;

class WilayahController extends Controller
{
    public function getProvinsi() {
        return response()->json(Provinsi::all());
    }

    public function getKabupaten($provinsi_id) {
        return response()->json(Kabupaten::where('provinsi_id', $provinsi_id)->get());
    }

    public function getKecamatan($kabupaten_kota_id) {
        return response()->json(Kecamatan::where('kabupaten_kota_id', $kabupaten_kota_id)->get());
    }

    public function getKelurahan($kecamatan_id) {
        return response()->json(Kelurahan::where('kecamatan_id', $kecamatan_id)->get());
    }
}