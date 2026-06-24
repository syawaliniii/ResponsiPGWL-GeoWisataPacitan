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
        Schema::create('wisata_points', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wisata');
            $table->string('kategori');
            $table->string('kecamatan');
            $table->string('alamat');
            $table->text('deskripsi');
            $table->integer('harga_tiket')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wisata_points');
    }
};
