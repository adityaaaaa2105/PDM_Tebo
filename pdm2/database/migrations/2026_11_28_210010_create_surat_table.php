<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->string('nomor_surat', 60)->unique();
            $table->date('tanggal');
            $table->string('perihal', 200);
            $table->string('asal_tujuan', 150);
            $table->text('ringkasan')->nullable();
            $table->string('file_path', 200)->nullable();
            $table->enum('status', ['Diproses', 'Selesai'])->default('Diproses');
            $table->text('disposisi')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('tanggal');
            $table->index('jenis');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};
