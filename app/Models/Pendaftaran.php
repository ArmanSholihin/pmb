<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;


class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';
    protected $fillable = [
        'nama_lengkap','alamat_ktp','alamat_saat_ini',
        'provinsi_id','kabupaten_kota_id','kecamatan_id','kelurahan_id',
        'nomor_telepon_wali','nomor_hp','email','kewarganegaraan',
        'tanggal_lahir','tempat_lahir','tempat_lahir_negara',
        'jenis_kelamin','status_menikah','agama',  'status_pembayaran',
        'jalur_pendaftaran',
        'status_pendaftar',
        'fakultas_pilihan_1',
        'prodi_pilihan_1',
        'fakultas_pilihan_2',
        'prodi_pilihan_2',
        'disabilitas',
        'sumber_pembiayaan',
        'alasan_prodi_1',
        'sumber_info',
    ];

    public function provinsi() {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }

    public function kabupaten() {
        return $this->belongsTo(Kabupaten::class, 'kabupaten_kota_id');
    }

    public function kecamatan() {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }

    public function kelurahan() {
        return $this->belongsTo(Kelurahan::class, 'kelurahan_id');
    }
}
