<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Models\Fakultas;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Http\Request;
use App\Models\CalonMahasiswa;
use Illuminate\Support\Facades\DB;

class CalonMahasiswaController extends Controller
{

    public function create()
    {
        $provinsi = Provinsi::all();
        $kabupaten = Kabupaten::all();
        $kecamatan = Kecamatan::all();
        $kelurahan = Kelurahan::all();
        $fakultas = Fakultas::all();
        $prodi = Prodi::all();

        return view('calon_mahasiswa.create', compact(
            'provinsi',
            'kabupaten',
            'kecamatan',
            'kelurahan',
            'fakultas',
            'prodi'
        ));
    }

    //simpen data pendaftar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'    => 'required|string|max:255',
            'alamat_ktp'      => 'required|string',
            'alamat_sekarang' => 'required|string',
            'nomor_telepon_wali'   => 'required|string|max:12',
            'nomor_hp'        => 'required|string|max:12',
            'email'           => 'required|email|max:255',
            'kewarganegaraan' => 'required|in:WNI Asli,WNI Keturunan,WNA',
            'negara_lahir'    => 'nullable|string|max:255',
            'tanggal_lahir'   => 'required|date',
            'tempat_lahir'    => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Pria,Wanita',
            'status_menikah' => 'required|in:Belum Menikah,Menikah,Janda/Duda',
            'agama' => 'required|in:Islam,Katolik,Kristen,Hindu,Budha',

            'provinsi_id'  => 'required|exists:provinsi,id',
            'kabupaten_kota_id' => 'required|exists:kabupaten_kota,id',
            'kecamatan_id' => 'required|exists:kecamatan,id',
            'kelurahan_id' => 'required|exists:kelurahan,id',

            'jalur_pendaftaran'  => 'required|in:Seleksi Rapor,Alumni',
            'status_pendaftar'   => 'required|in:Baru,Pindahan Luar Kampus,Pindahan Luar Fakultas,Pindahan Luar Prodi',

            'fakultas_pilihan_1' => 'required|exists:fakultas,id',
            'prodi_pilihan_1'    => 'required|exists:prodi,id',
            'fakultas_pilihan_2' => 'required|exists:fakultas,id',
            'prodi_pilihan_2'    => 'required|exists:prodi,id',

            'disabilitas'        => 'required|in:Ya,Tidak',
            'sumber_pembiayaan'  => 'required|in:Sendiri,Orang Tua,Beasiswa',
            'alasan_prodi_1'     => 'required|in:Fasilitas Lengkap,Biaya Terjangkau,Rekomendasi Orang Tua',
            'sumber_info'        => 'required|in:TikTok,YouTube,Instagram',
        ]);

        $validated['user_id'] = auth()->id();

        //order id buat pembayaran
        $validated['order_id'] = 'ORDER-' . time() . '-' . rand(1000, 9999);
        $validated['status_pembayaran'] = 'pending';

        // buat nyimpen data pendaftaran/calon mahasiswa
        $calon = CalonMahasiswa::create($validated);

        // buat redirect ke halaman checkout
        return redirect()->route('pembayaran.checkout', ['id' => $calon->id])->with('success', 'Pendaftaran berhasil! Silakan lanjut ke pembayaran.');
    }
}
