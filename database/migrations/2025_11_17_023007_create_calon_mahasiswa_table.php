<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('calon_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('nama_lengkap');
            $table->string('email');
            $table->text('alamat_ktp');
            $table->text('alamat_sekarang');
            $table->foreignId('provinsi_id')->constrained('provinsi');
            $table->foreignId('kabupaten_kota_id')->constrained('kabupaten_kota');
            $table->foreignId('kecamatan_id')->constrained('kecamatan');
            $table->foreignId('kelurahan_id')->constrained('kelurahan');

            $table->string('nomor_telepon_wali');
            $table->string('nomor_hp');
            $table->enum('kewarganegaraan', ['WNI Asli', 'WNI Keturunan', 'WNA']);
            $table->date('tanggal_lahir');
            $table->string('tempat_lahir'); 
            $table->string('negara_lahir')->nullable(); 
            $table->enum('jenis_kelamin', ['Pria', 'Wanita']);
            $table->enum('status_menikah', ['Belum Menikah', 'Menikah', 'Janda/Duda']);
            $table->enum('agama', ['Islam', 'Katolik', 'Kristen', 'Hindu', 'Budha']);

            $table->enum('jalur_pendaftaran', ['Seleksi Rapor', 'Alumni']);
            $table->enum('status_pendaftar', ['Baru', 'Pindahan Luar Kampus', 'Pindahan Luar Fakultas', 'Pindahan Luar Prodi'])->after('jalur_pendaftaran');
            
            $table->unsignedBigInteger('fakultas_pilihan_1')->after('status_pendaftar');
            $table->unsignedBigInteger('prodi_pilihan_1')->after('fakultas_pilihan_1');
            $table->unsignedBigInteger('fakultas_pilihan_2')->after('prodi_pilihan_1');
            $table->unsignedBigInteger('prodi_pilihan_2')->after('fakultas_pilihan_2');

            $table->enum('disabilitas', ['Ya', 'Tidak'])->after('prodi_pilihan_2');
            $table->enum('sumber_pembiayaan', ['Sendiri', 'Orang Tua', 'Beasiswa'])->after('disabilitas');
            $table->enum('alasan_prodi_1', ['Fasilitas Lengkap','Biaya Terjangkau','Rekomendasi Orang Tua'])->after('sumber_pembiayaan');
            $table->enum('sumber_info', ['TikTok','YouTube','Instagram'])->after('alasan_prodi_1');

            $table->foreign('fakultas_pilihan_1')->references('id')->on('fakultas')->cascadeOnDelete();
            $table->foreign('prodi_pilihan_1')->references('id')->on('prodi')->cascadeOnDelete();
            $table->foreign('fakultas_pilihan_2')->references('id')->on('fakultas')->cascadeOnDelete();
            $table->foreign('prodi_pilihan_2')->references('id')->on('prodi')->cascadeOnDelete();

            $table->string('order_id');
            $table->enum('status_pembayaran', ['pending','paid','failed'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calon_mahasiswa');
    }
};