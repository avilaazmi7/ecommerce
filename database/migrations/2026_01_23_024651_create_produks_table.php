<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();

            // 🔥 PEMILIK PRODUK (PENJUAL)
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('kategori_id', 20);
            $table->string('nama_produk');
            $table->text('deskripsi')->nullable();
            $table->integer('harga');
            $table->integer('stok');
            $table->integer('berat')->comment('gram');
            $table->string('ukuran')->nullable();
            $table->string('warna')->nullable();
            $table->decimal('rating', 2, 1)->default(0);
            $table->integer('terjual')->default(0);
            $table->longText('foto')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();

            // relasi ke kategori
            $table->foreign('kategori_id')
                  ->references('ID')
                  ->on('kategori')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
