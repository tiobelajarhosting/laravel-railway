<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('heroes', function (Blueprint $table) {
            $table->id();
            $table->string('small_title')->nullable(); // small title
            $table->string('title'); // judul utama
            $table->text('desc')->nullable(); // deskripsi
            $table->string('button')->nullable(); // teks tombol
            $table->string('image')->nullable(); // nama file atau path gambar
            $table->json('badges')->nullable(); // array badge
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('heroes');
    }
};
