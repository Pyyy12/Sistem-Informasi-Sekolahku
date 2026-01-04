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
    Schema::create('absensis', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke tabel users (Siswa)
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        $table->date('tanggal'); // Tanggal absen
        $table->time('jam_masuk'); // Jam saat klik tombol kamera
        $table->string('foto_absen'); // Nama file gambar di storage
        $table->enum('status', ['hadir', 'terlambat'])->default('hadir');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
