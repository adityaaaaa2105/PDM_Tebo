<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amal_usaha', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->enum('kategori', ['pendidikan', 'kesehatan', 'sosial', 'ekonomi']);
            $table->string('alamat', 250)->nullable();
            $table->string('pimpinan', 120)->nullable();
            $table->string('kontak', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amal_usaha');
    }
};
