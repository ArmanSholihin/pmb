@extends('layouts.app') 

@section('title', 'Beranda PMB Online')

@section('content')
<!-- Hero Section -->
<section class="relative bg-cover bg-center bg-no-repeat text-white py-40 text-center" style="background-image: url({{ asset('images/cards/card3.jpg') }});">
    <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">Selamat Datang di PMB Universitas YARSI</h1>
        <p class="text-xl md:text-2xl mb-8">Daftar sekarang untuk menjadi bagian dari universitas kami dan wujudkan masa depanmu!</p>
        <a href="{{ route('calon_mahasiswa.register') }}" class="px-8 py-4 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
            Daftar Sekarang
        </a>
    </div>
</section>


<!-- Informasi Program Studi dengan Foto -->
<section class="max-w-7xl mx-auto px-6 py-16 bg-white">
    <h2 class="text-3xl font-semibold text-center mb-12 text-gray-800">Program Studi Unggulan</h2>
    <div class="grid gap-8 md:grid-cols-3">
        <div class="bg-blue-100 rounded-lg shadow p-6 text-center">
            <img src="{{ asset('images/cards/card2.jpg') }}" alt="Teknik Informatika" class="mx-auto mb-4 rounded">
            <h3 class="text-xl font-semibold mb-2 text-gray-800">Teknik Informatika</h3>
            <p>Menghasilkan lulusan yang kompeten dalam pengembangan software, jaringan, dan keamanan siber.</p>
        </div>
        <div class="bg-blue-100 rounded-lg shadow p-6 text-center">
            <img src="{{ asset('images/cards/card2.jpg') }}" alt="Manajemen" class="mx-auto mb-4 rounded">
            <h3 class="text-xl font-semibold mb-2 text-gray-800">Manajemen</h3>
            <p>Memiliki kemampuan analisis bisnis, manajemen proyek, dan kepemimpinan yang handal.</p>
        </div>
        <div class="bg-blue-100 rounded-lg shadow p-6 text-center">
            <img src="{{ asset('images/cards/card2.jpg') }}" alt="Ilmu Komunikasi" class="mx-auto mb-4 rounded">
            <h3 class="text-xl font-semibold mb-2 text-gray-800">Ilmu Komunikasi</h3>
            <p>Membekali mahasiswa dengan keterampilan komunikasi, media, dan public relations profesional.</p>
        </div>
    </div>
<div class="col-span-2 rounded-lg bg-blue-100 p-8 md:px-12 shadow ring-1 ring-blue-200 mt-8 text-center">
    <h2 class="text-3xl font-semibold mb-4 text-gray-800">Akreditasi dan Jaminan Kualitas</h2>
    <p class="text-lg text-gray-700 mb-2">
        Seluruh program studi di universitas kami telah memperoleh <span class="font-semibold text-blue-600">akreditasi A</span> dari Badan Akreditasi Nasional Perguruan Tinggi (BAN-PT), menjamin standar pendidikan yang tinggi dan diakui secara nasional.
    </p>
    <p class="text-gray-700 mb-4">
        Dengan akreditasi ini, lulusan kami memiliki kompetensi yang mumpuni, siap bersaing di dunia kerja maupun melanjutkan studi ke jenjang lebih tinggi.
    </p>
    <p class="text-gray-800 font-semibold">
        Bergabunglah dengan kami dan pastikan masa depan akademik Anda berada di tangan yang tepat!
    </p>
</div>

    <!-- Video Player -->
    <div class="mt-12 max-w-4xl mx-auto">
        <div class="relative" style="padding-top: 56.25%;"> <!-- 16:9 ratio -->
            <iframe class="absolute top-0 left-0 w-full h-full rounded-lg shadow-lg" 
                    src="https://www.youtube.com/embed/fBCCUPPFAh0?si=Wz0hZryq96QoAmM-" 
                    title="Video PMB Online" frameborder="0" allowfullscreen>
            </iframe>
        </div>
    </div>
</section>

<!-- Informasi Pendaftaran dengan background biru muda -->
<div class="col-span-2 rounded-lg bg-blue-100 p-8 md:px-12 shadow ring-1 ring-blue-200 mt-8">
    <h2 class="text-2xl font-semibold text-blue-800">Informasi Pendaftaran Mahasiswa Baru</h2>
    <p class="mt-4 text-sm/relaxed text-blue-800">
        Selamat datang di portal Pendaftaran Mahasiswa Baru Online. Berikut informasi penting untuk calon mahasiswa:
    </p>
    <ul class="mt-4 list-disc list-inside space-y-2 text-sm/relaxed text-blue-800">
        <li><strong>Jadwal Pendaftaran:</strong> 1 Juni 2025 - 30 Juli 2025</li>
        <li><strong>Persyaratan:</strong> Ijazah terakhir, KTP, pas foto terbaru</li>
        <li><strong>Biaya Pendaftaran:</strong> Rp 500.000,- (dapat dibayarkan via transfer bank)</li>
        <li><strong>Cara Mendaftar:</strong> Klik tombol <span class="underline">Daftar Sekarang</span>, isi formulir pendaftaran online, lalu unggah dokumen yang diperlukan</li>
        <li><strong>Informasi Lebih Lanjut:</strong> Hubungi 021-123121 atau email infoyarsi@gmail.com</li>
    </ul>
    <div class="mt-6 flex justify-center lg:justify-start">
        <a href="{{ route('calon_mahasiswa.register') }}" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
            Daftar Sekarang
        </a>
    </div>
</div>


    <!-- Fitur Pendaftaran -->
    <section class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-semibold mb-8 text-gray-800">Mengapa Daftar Online?</h2>
            <div class="grid gap-8 md:grid-cols-3">
                <div class="bg-blue-100 rounded-lg shadow p-6">
                    <h3 class="font-semibold mb-2 text-gray-800">Praktis</h3>
                    <img src="{{ asset('images/cards/card4.png') }}" alt="Teknik Informatika" class="mx-auto mb-4 rounded">
                    <p>Daftar kapan saja dan di mana saja tanpa harus datang ke kampus.</p>
                </div>
                <div class="bg-blue-100 rounded-lg shadow p-6">
                    <h3 class="font-semibold mb-2 text-gray-800">Cepat</h3>
                    <img src="{{ asset('images/cards/card5.png') }}" alt="Teknik Informatika" class="mx-auto mb-4 rounded">
                    <p>Proses pendaftaran yang mudah dan cepat dengan sistem otomatis.</p>
                </div>
                <div class="bg-blue-100 rounded-lg shadow p-6">
                    <h3 class="font-semibold mb-2 text-gray-800">Transparan</h3>
                    <img src="{{ asset('images/cards/card6.png') }}" alt="Teknik Informatika" class="mx-auto mb-4 rounded">
                    <p>Memantau status pendaftaran dan kelengkapan berkas secara real-time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni / Info Tambahan -->
    <section class="max-w-7xl mx-auto px-6 py-16 text-center bg-white rounded-lg">
        <h2 class="text-3xl font-semibold mb-8 text-gray-800">Apa Kata Mahasiswa?</h2>
        <div class="grid gap-8 md:grid-cols-2">
            <div class="bg-blue-100 rounded-lg shadow p-6">
                <p>"Proses pendaftaran online sangat mudah dan cepat. Saya bisa langsung memilih program studi favorit saya!"</p>
                <p class="mt-2 font-semibold text-gray-800">– Aisyah, Mahasiswa Baru 2024</p>
            </div>
            <div class="bg-blue-100 rounded-lg shadow p-6">
                <p>"Website PMB ini sangat membantu, semua informasi tersedia lengkap dan jelas."</p>
                <p class="mt-2 font-semibold text-gray-800">– Rizki, Mahasiswa Baru 2024</p>
            </div>
        </div>
    </section>
@endsection
