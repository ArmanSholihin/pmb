@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="max-w-5xl mx-auto mt-8 space-y-6 shadow-2xl bg-white p-6 rounded-lg">

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded" role="alert">
            {{ session('success') }}
        </div>
    @endif
    
        <h2 class="text-2xl font-semibold mb-4 border-b pb-2">My Profile</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="font-semibold">Nama Lengkap</p>
                <p>{{ $user->name }}</p>
            </div>
            <div>
                <p class="font-semibold">Email</p>
                <p>{{ $user->email }}</p>
            </div>
            <div>
                <p class="font-semibold">Nomor HP</p>
                <p>{{ $calon->nomor_hp ?? '-' }}</p>
            </div>
            <div>
                <p class="font-semibold">Status Pembayaran</p>
                @php
                    $status = $calon->status_pembayaran ?? 'pending';
                    $color = match($status) {
                        'pending' => 'yellow-400',
                        'paid' => 'green-500',
                        'failed' => 'red-500',
                        default => 'gray-400',
                    };
                @endphp
                <span class="font-bold text-{{ $color }}">{{ ucfirst($status) }}</span>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="mt-6 space-y-4" id="password-form">
            @csrf
            @method('PATCH')
            <h3 class="font-semibold text-lg">Ubah Kata Sandi</h3>

            <div>
                <label class="block font-medium">Kata Sandi Baru</label>
                <input type="password" name="password" class="w-full border px-3 py-2 rounded" minlength="8" required>
                <p class="text-red-500 text-sm mt-1 hidden" id="password-error">Password harus terdiri dari minimal 8 karakter.</p>
            </div>

            <div>
                <label class="block font-medium">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" class="w-full border px-3 py-2 rounded" minlength="8" required>
                <p class="text-red-500 text-sm mt-1 hidden" id="confirm-error">Password konfirmasi harus sama dengan password baru.</p>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                Ubah Kata Sandi
            </button>
        </form>

<br>


    {{-- Tabel Data Diri --}}
    @if($calon)
        <!-- <div class="bg-white shadow rounded p-6 overflow-x-auto"> -->
            
            <h2 class="text-2xl font-semibold mb-4 border-b pb-2">Data Diri Calon Mahasiswa</h2>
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
                        <td class="font-semibold p-2">Nomor Telepon</td>
                        <td class="p-2">{{ $calon->nomor_telepon_wali ?? '-' }}</td>
                    </tr>
                    <tr class="border-b">
                        <td class="font-semibold p-2">Nomor HP</td>
                        <td class="p-2">{{ $calon->nomor_hp ?? '-' }}</td>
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
    @endif
</div>

<script>
const passwordInput = document.querySelector('input[name="password"]');
const confirmInput = document.querySelector('input[name="password_confirmation"]');
const passwordError = document.getElementById('password-error');
const confirmError = document.getElementById('confirm-error');
const form = document.getElementById('password-form');

passwordInput.addEventListener('input', () => {
    passwordError.classList.toggle('hidden', passwordInput.value.length >= 8);
});

confirmInput.addEventListener('input', () => {
    confirmError.classList.toggle('hidden', confirmInput.value === passwordInput.value);
});

form.addEventListener('submit', (e) => {
    let valid = true;

    if (passwordInput.value.length < 8) {
        passwordError.classList.remove('hidden');
        valid = false;
    }

    if (confirmInput.value !== passwordInput.value) {
        confirmError.classList.remove('hidden');
        valid = false;
    }

    if (!valid) e.preventDefault();
});
</script>
@endsection
