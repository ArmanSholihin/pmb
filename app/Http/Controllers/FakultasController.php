<?php

namespace App\Http\Controllers;

use App\Models\Prodi;

class FakultasController extends Controller
{
    public function getProdi($fakultas_id)
    {
        $prodi = Prodi::where('fakultas_id', $fakultas_id)->get();
        return response()->json($prodi);
    }
}
