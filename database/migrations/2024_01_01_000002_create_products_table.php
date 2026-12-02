<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('kategori')->nullable();
            $table->string('berat')->default('150 gr');
            $table->text('deskripsi')->nullable();
            $table->text('rasa')->nullable();
            $table->string('daya_tahan_segel')->nullable();
            $table->string('daya_tahan_buka')->nullable();
            $table->text('saran_penyajian')->nullable();
            $table->unsignedBigInteger('harga')->default(0); // TODO: ganti dengan harga asli
            $table->boolean('best_seller')->default(false);
            $table->string('badge')->nullable();
            $table->string('badge_class')->nullable();
            $table->boolean('aktif')->default(true);
            $table->string('gambar')->nullable();
            $table->integer('stok')->default(0); // TODO: ganti dengan stok asli
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
