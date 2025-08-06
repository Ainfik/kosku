<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('kamars', function (Blueprint $table) {
        $table->id();
        $table->string('nama'); // Contoh: Kamar A01
        $table->string('alamat'); // Lokasi
        $table->string('status'); // Tersedia / Disewa
        $table->decimal('harga', 12, 0);
        $table->string('fasilitas')->nullable(); // AC,Kipas,Kamar Mandi Dalam
        $table->string('gambar')->nullable(); // URL gambar
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
