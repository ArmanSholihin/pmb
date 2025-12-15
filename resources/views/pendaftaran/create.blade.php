@extends('layouts.app')

@section('title', 'Pendaftaran Calon Mahasiswa')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white shadow-lg rounded">
    <h2 class="text-2xl font-semibold mb-6 text-center">Form Pendaftaran Calon Mahasiswa</h2>

    @if(session('success'))
        <div class="bg-green-200 p-3 rounded mb-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
    <div class="bg-red-200 p-3 rounded mb-4 text-red-800">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <form action="{{ route('calon_mahasiswa.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="w-full border px-3 py-2 rounded" required>
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div>
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Pria">Pria</option>
                    <option value="Wanita">Wanita</option>
                </select>
            </div>
            <div>
                <label>Agama</label>
                <select name="agama" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Agama --</option>
                    <option value="Islam">Islam</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                </select>
            </div>

            <div>
                <label>Status Menikah</label>
                <select name="status_menikah" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Belum Menikah">Belum Menikah</option>
                    <option value="Menikah">Menikah</option>
                    <option value="Janda/Duda">Janda/Duda</option>
                </select>
            </div>
            <div>
                <label>Kewarganegaraan</label>
                <select name="kewarganegaraan" id="kewarganegaraan" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Kewarganegaraan --</option>
                    <option value="WNI Asli">WNI Asli</option>
                    <option value="WNI Keturunan">WNI Keturunan</option>
                    <option value="WNA">WNA</option>
                </select>
            </div>

            <div>
                <label>Alamat KTP</label>
                <textarea name="alamat_ktp" class="w-full border px-3 py-2 rounded h-24" required></textarea>
            </div>
            <div>
                <label>Alamat Saat Ini</label>
                <textarea name="alamat_sekarang" class="w-full border px-3 py-2 rounded h-24" required></textarea>
            </div>

            <div>
                <label>Provinsi</label>
                <select name="provinsi_id" id="provinsi_id" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach($provinsi as $prov)
                        <option value="{{ $prov->id }}">{{ $prov->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Kabupaten/Kota</label>
                <select name="kabupaten_kota_id" id="kabupaten_kota_id" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Kabupaten --</option>
                </select>
            </div>

            <div>
                <label>Kecamatan</label>
                <select name="kecamatan_id" id="kecamatan_id" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Kecamatan --</option>
                </select>
            </div>

            <div>
                <label>Kelurahan</label>
                <select name="kelurahan_id" id="kelurahan_id" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Kelurahan --</option>
                </select>
            </div>

            <div>
                <label>Nomor Telepon (Orang Tua/Wali) </label>
                    <input type="text" 
                        name="nomor_telepon_wali" 
                        class="w-full border px-3 py-2 rounded"
                        required
                        pattern="[0-9]{10,14}"
                        title="Nomor telepon harus berupa angka (10-14 angka)">
            </div>
            <div>
                <label>Nomor HP</label>
                    <input type="text" 
                    name="nomor_hp" 
                    class="w-full border px-3 py-2 rounded"
                    required
                    pattern="[0-9]{10,14}"
                    title="Nomor telepon harus berupa angka (10-14 angka)">
            </div>

            <div>
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="w-full border px-3 py-2 rounded" required>
            </div>
            <div>
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div>
                <label>Negara Lahir (Isi jika anda WNA/WNI Keturunan)</label>
                <input type="text" name="negara_lahir" class="w-full border px-3 py-2 rounded">
            </div>

            <div>
                <label>Jalur Pendaftaran</label>
                <select name="jalur_pendaftaran" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Jalur Pendaftaran --</option>
                    <option value="Seleksi Rapor">Seleksi Rapor</option>
                    <option value="Alumni">Alumni</option>
                </select>
            </div>
            <div>
                <label>Status Pendaftar</label>
                <select name="status_pendaftar" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Status Pendaftaran --</option>
                    <option value="Baru">Baru</option>
                    <option value="Pindahan Luar Kampus">Pindahan Luar Kampus</option>
                    <option value="Pindahan Luar Fakultas">Pindahan Luar Fakultas</option>
                    <option value="Pindahan Luar Prodi">Pindahan Luar Prodi</option>
                </select>
            </div>

            <div>
                <label>Fakultas Pilihan 1</label>
                <select name="fakultas_pilihan_1" id="fakultas_pilihan_1" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Fakultas --</option>
                    @foreach($fakultas as $f)
                        <option value="{{ $f->id }}">{{ $f->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Prodi Pilihan 1</label>
                <select name="prodi_pilihan_1" id="prodi_pilihan_1" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Prodi --</option>
                </select>
            </div>

            <div>
                <label>Fakultas Pilihan 2</label>
                <select name="fakultas_pilihan_2" id="fakultas_pilihan_2" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Fakultas --</option>
                    @foreach($fakultas as $f)
                        <option value="{{ $f->id }}">{{ $f->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Prodi Pilihan 2</label>
                <select name="prodi_pilihan_2" id="prodi_pilihan_2" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Prodi --</option>
                </select>
            </div>

            <div>
                <label>Disabilitas</label>
                <select name="disabilitas" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih --</option>
                    <option value="Tidak">Tidak</option>
                    <option value="Ya">Ya</option>
                </select>
            </div>
            <div>
                <label>Sumber Pembiayaan</label>
                <select name="sumber_pembiayaan" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Sumber Pembiayaan --</option>
                    <option value="Sendiri">Sendiri</option>
                    <option value="Orang Tua">Orang Tua</option>
                    <option value="Beasiswa">Beasiswa</option>
                </select>
            </div>

            <div>
                <label>Alasan Memilih Prodi Pilihan 1</label>
                <select name="alasan_prodi_1" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Alasan --</option>
                    <option value="Fasilitas Lengkap">Fasilitas Lengkap</option>
                    <option value="Biaya Terjangkau">Biaya Terjangkau</option>
                    <option value="Rekomendasi Orang Tua">Rekomendasi Orang Tua</option>
                </select>
            </div>
            <div>
                <label>Saya mengetahui Universitas YARSI dari</label>
                <select name="sumber_info" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih --</option>
                    <option value="TikTok">TikTok</option>
                    <option value="YouTube">YouTube</option>
                    <option value="Instagram">Instagram</option>
                </select>
            </div>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 mt-6 w-full md:w-auto">
            Daftar
        </button>
    </form>
</div>

<script>
document.getElementById('fakultas_pilihan_1').addEventListener('change', function() {
    let fakultasId = this.value;
    let prodiDropdown = document.getElementById('prodi_pilihan_1');

    prodiDropdown.innerHTML = '<option value="">Loading...</option>';

    fetch('/fakultas/' + fakultasId + '/prodi')
        .then(response => response.json())
        .then(data => {
            prodiDropdown.innerHTML = '<option value="">-- Pilih Prodi --</option>';
            data.forEach(prodi => {
                prodiDropdown.innerHTML += `<option value="${prodi.id}">${prodi.nama}</option>`;
            });
        })
        .catch(err => {
            console.error(err);
            prodiDropdown.innerHTML = '<option value="">-- Gagal memuat Prodi --</option>';
        });
});

document.getElementById('fakultas_pilihan_2').addEventListener('change', function() {
    let fakultasId = this.value;
    let prodiDropdown = document.getElementById('prodi_pilihan_2');

    prodiDropdown.innerHTML = '<option value="">Loading...</option>';

    fetch('/fakultas/' + fakultasId + '/prodi')
        .then(response => response.json())
        .then(data => {
            prodiDropdown.innerHTML = '<option value="">-- Pilih Prodi --</option>';
            data.forEach(prodi => {
                prodiDropdown.innerHTML += `<option value="${prodi.id}">${prodi.nama}</option>`;
            });
        })
        .catch(err => {
            console.error(err);
            prodiDropdown.innerHTML = '<option value="">-- Gagal memuat Prodi --</option>';
        });
});


    document.getElementById('provinsi_id').addEventListener('change', function () {
        let provinsiId = this.value;
        let kabupatenDropdown = document.getElementById('kabupaten_kota_id');
        let kecamatanDropdown = document.getElementById('kecamatan_id');
        let kelurahanDropdown = document.getElementById('kelurahan_id');

        kabupatenDropdown.innerHTML = '<option>Loading...</option>';
        kecamatanDropdown.innerHTML = '<option>-- Pilih Kecamatan --</option>';
        kelurahanDropdown.innerHTML = '<option>-- Pilih Kelurahan --</option>';

        fetch('/wilayah/kabupaten/' + provinsiId)
            .then(res => res.json())
            .then(data => {
                kabupatenDropdown.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';
                data.forEach(kab => {kabupatenDropdown.innerHTML += `<option value="${kab.id}">${kab.nama}</option>`;
                });
            });
    });


    document.getElementById('kabupaten_kota_id').addEventListener('change', function () {
        let kabupatenId = this.value;
        let kecamatanDropdown = document.getElementById('kecamatan_id');
        let kelurahanDropdown = document.getElementById('kelurahan_id');

        kecamatanDropdown.innerHTML = '<option>Loading...</option>';
        kelurahanDropdown.innerHTML = '<option>-- Pilih Kelurahan --</option>';

        fetch('/wilayah/kecamatan/' + kabupatenId)
            .then(res => res.json())
            .then(data => {
                kecamatanDropdown.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                data.forEach(kec => {kecamatanDropdown.innerHTML += `<option value="${kec.id}">${kec.nama}</option>`;
                });
            });
    });
    
    document.getElementById('kecamatan_id').addEventListener('change', function () {
        let kecamatanId = this.value;
        let kelurahanDropdown = document.getElementById('kelurahan_id');

        kelurahanDropdown.innerHTML = '<option>Loading...</option>';

        fetch('/wilayah/kelurahan/' + kecamatanId)
            .then(res => res.json())
            .then(data => {
                kelurahanDropdown.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
                data.forEach(kel => {kelurahanDropdown.innerHTML += `<option value="${kel.id}">${kel.nama}</option>`;
                });
            });
    });
</script>
@endsection
