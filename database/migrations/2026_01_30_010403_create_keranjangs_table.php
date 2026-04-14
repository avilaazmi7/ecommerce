<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('keranjangs', function (Blueprint $table) {
         $table->id('keranjang_id');           // primary key
            $table->unsignedBigInteger('user_id'); // kolom user_id
            $table->unsignedBigInteger('produk_id');
            $table->string('warna')->nullable();
            $table->string('ukuran')->nullable();
            $table->integer('jumlah');
            $table->timestamps();

            // foreign key
            $table->foreign('produk_id')
                ->references('id')
                ->on('produks')
                ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjangs');

    }
};


