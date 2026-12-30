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
        Schema::create('properti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->foreignId('kecamatan_id')->constrained('kecamatan')->restrictOnDelete();

            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('alamat');
            $table->unsignedBigInteger('harga');

            $table->unsignedInteger('luas_tanah')->nullable();
            $table->unsignedInteger('luas_bangunan')->nullable();
            $table->unsignedTinyInteger('kamar_tidur')->nullable();
            $table->unsignedTinyInteger('kamar_tidur')->nullable();
            $table->unsignedTinyInteger('jumlah_lantai')->nullable();
            $table->unsignedInteger('daya_listrik')->nullable();
            $table->unsignedTinyInteger('garasi')->nullable();
            $table->enum('sertifikat', ['SHM', 'HGB', 'SHMSRS', 'Girik', 'Lainnya'])->nullable();
            
            $table->enum('status_verifikasi', ['menunggu', 'aktif', 'ditolak'])->default('menunggu');
            $table->text('alasan_penolakan')->nullable();
            $table->enum('status_jual', ['tersedia', 'terjual'])->default('tersedia');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status_verifikasi', 'status_jual', 'created_at'], 'idx_tampil');
            $table->index(['kategori_id', 'status_verifikasi', 'status_jual', 'created_at'], 'idx_kategori_tampil');
            $table->index('harga', 'idx_harga');
            $table->fullText(['judul', 'deskripsi', 'alamat'], 'idx_cari');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properti');
    }
};
