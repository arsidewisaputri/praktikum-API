<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prodis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_prodi')->unique();
            $table->string('nama_prodi');
            $table->string('jenjang_prodi');
            $table->integer('jumlah_mahasiswa');
            $table->integer('jumlah_dosen');
            $table->unsignedBigInteger('fakultas_id')->nullable();  // <--- ini
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prodis');
    }
};
