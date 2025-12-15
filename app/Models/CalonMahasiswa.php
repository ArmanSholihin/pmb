<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalonMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'calon_mahasiswa';

protected $fillable = [
    'user_id',
    'nama_lengkap',
    'alamat_ktp',
    'alamat_sekarang',
    'provinsi_id',
    'kabupaten_kota_id',
    'kecamatan_id',
    'kelurahan_id',
    'nomor_telepon_wali',
    'nomor_hp',
    'email',
    'kewarganegaraan',
    'tanggal_lahir',
    'tempat_lahir',
    'negara_lahir',
    'jenis_kelamin',
    'status_menikah',
    'agama',
    'order_id',
    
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
    'status_pembayaran',
    'bukti_pembayaran'
];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
public function provinsi() { return $this->belongsTo(\App\Models\Provinsi::class, 'provinsi_id'); }
public function kabupaten() { return $this->belongsTo(\App\Models\Kabupaten::class, 'kabupaten_kota_id'); }
public function kecamatan() { return $this->belongsTo(\App\Models\Kecamatan::class, 'kecamatan_id'); }
public function kelurahan() { return $this->belongsTo(\App\Models\Kelurahan::class, 'kelurahan_id'); }




public function fakultas1()
{
    return $this->belongsTo(\App\Models\Fakultas::class, 'fakultas_pilihan_1');
}

public function prodi1()
{
    return $this->belongsTo(\App\Models\Prodi::class, 'prodi_pilihan_1');
}

public function fakultas2()
{
    return $this->belongsTo(\App\Models\Fakultas::class, 'fakultas_pilihan_2');
}

public function prodi2()
{
    return $this->belongsTo(\App\Models\Prodi::class, 'prodi_pilihan_2');
}

}
