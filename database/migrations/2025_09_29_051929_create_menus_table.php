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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // nama menu
            $table->decimal('price', 10, 2); // harga
            $table->string('image')->nullable(); // path gambar
            $table->string('tag')->nullable(); // contoh: Hot, New
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); 
            $table->boolean('is_featured')->default(false); // untuk "Top Picks" di home
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
