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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('judul');            // Judul buku
            $table->string('pengarang');        // Nama penulis/pengarang
            $table->string('penerbit');         // Nama penerbit
            $table->integer('tahun_terbit');    // Tahun terbit (integer agar bisa divalidasi)
            $table->integer('stok');            // Jumlah stok buku
            $table->integer('jumlah_halaman');  // JUMLAH_HALAMAN (Pakai underscore, jangan spasi!)
            $table->text('deskripsi');          // Deskripsi panjang (pakai text, bukan string)
            $table->string('foto')->nullable(); // Kolom untuk path gambar cover
            $table->timestamps();               // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};