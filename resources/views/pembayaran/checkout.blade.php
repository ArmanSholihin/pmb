@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded mt-6">

    <h3 class="text-xl font-semibold mb-4 border-b pb-2">
        Data Pendaftaran Calon Mahasiswa
    </h3>

    <table class="w-full text-sm border">
        <tbody>

            <tr class="bg-gray-50 border-b">
                <td colspan="2" class="font-bold p-2">Informasi Pribadi</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2 w-1/3">Nama Lengkap</td>
                <td class="p-2">{{ $calon->nama_lengkap }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Email</td>
                <td class="p-2">{{ $calon->email ?? '-' }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Jenis Kelamin</td>
                <td class="p-2">{{ $calon->jenis_kelamin }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Agama</td>
                <td class="p-2">{{ $calon->agama }}</td>
            </tr>

            <tr class="bg-gray-50 border-b">
                <td colspan="2" class="font-bold p-2">Alamat Domisili</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Alamat KTP</td>
                <td class="p-2">{{ $calon->alamat_ktp }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Alamat Sekarang</td>
                <td class="p-2">{{ $calon->alamat_sekarang }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Provinsi</td>
                <td class="p-2">{{ $calon->provinsi->nama ?? '-' }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Kabupaten / Kota</td>
                <td class="p-2">{{ $calon->kabupaten->nama ?? '-' }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Kecamatan</td>
                <td class="p-2">{{ $calon->kecamatan->nama ?? '-' }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Kelurahan</td>
                <td class="p-2">{{ $calon->kelurahan->nama ?? '-' }}</td>
            </tr>

            <tr class="bg-gray-50 border-b">
                <td colspan="2" class="font-bold p-2">Kontak</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Nomor Telepon (orang tua/wali)</td>
                <td class="p-2">{{ $calon->nomor_telepon_wali ?? '-' }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Nomor HP</td>
                <td class="p-2">{{ $calon->nomor_hp }}</td>
            </tr>

            <tr class="bg-gray-50 border-b">
                <td colspan="2" class="font-bold p-2">Data Kelahiran</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Kewarganegaraan</td>
                <td class="p-2">{{ $calon->kewarganegaraan }}</td>
            </tr>

            @if($calon->kewarganegaraan === 'WNA')
            <tr class="border-b">
                <td class="font-semibold p-2">Negara Asal</td>
                <td class="p-2">{{ $calon->negara_lahir }}</td>
            </tr>
            @endif

            <tr class="border-b">
                <td class="font-semibold p-2">Tanggal Lahir</td>
                <td class="p-2">{{ $calon->tanggal_lahir }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Tempat Lahir</td>
                <td class="p-2">{{ $calon->tempat_lahir }}</td>
            </tr>

            <tr class="bg-gray-50 border-b">
                <td colspan="2" class="font-bold p-2">Informasi Pendaftaran</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Jalur Pendaftaran</td>
                <td class="p-2">{{ $calon->jalur_pendaftaran }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Status Pendaftar</td>
                <td class="p-2">{{ $calon->status_pendaftar }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Fakultas Pilihan 1</td>
                <td class="p-2">{{ $calon->fakultas1->nama ?? '-' }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Prodi Pilihan 1</td>
                <td class="p-2">{{ $calon->prodi1->nama ?? '-' }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Fakultas Pilihan 2</td>
                <td class="p-2">{{ $calon->fakultas2->nama ?? '-' }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Prodi Pilihan 2</td>
                <td class="p-2">{{ $calon->prodi2->nama ?? '-' }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Disabilitas</td>
                <td class="p-2">{{ $calon->disabilitas }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Sumber Pembiayaan</td>
                <td class="p-2">{{ $calon->sumber_pembiayaan }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Alasan Memilih Prodi</td>
                <td class="p-2">{{ $calon->alasan_prodi_1 }}</td>
            </tr>

            <tr class="border-b">
                <td class="font-semibold p-2">Sumber Informasi</td>
                <td class="p-2">{{ $calon->sumber_info }}</td>
            </tr>

            <tr class="bg-gray-100 border-b">
                <td class="font-bold p-2">Total Pembayaran</td>
                <td class="p-2 font-bold text-blue-700">Rp 500.000</td>
            </tr>

            <tr>
                <td class="font-bold p-2">Status Pembayaran</td>
                <td class="p-2">{{ ucfirst($calon->status_pembayaran ?? 'pending') }}</td>
            </tr>
        </tbody>
    </table>

<form action="{{ route('pembayaran.upload', ['id' => $calon->id]) }}" method="POST" enctype="multipart/form-data" class="mt-4">
    @csrf
    <div class="mb-4">
        <label class="font-semibold">Upload Bukti Pembayaran (Foto/PDF)</label>
        <input type="file" name="bukti_pembayaran" accept="image/*,.pdf" class="w-full border px-3 py-2 rounded" required>
    </div>
    <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 transition">
        Kirim Bukti Pembayaran
    </button>
</form>


</div>
@endsection
