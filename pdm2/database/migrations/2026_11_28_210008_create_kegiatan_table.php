<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('lokasi', 150);
            $table->foreignId('majelis_id')->nullable()->constrained('majelis')->nullOnDelete();
            $table->enum('status', ['Rencana', 'Berlangsung', 'Selesai'])->default('Rencana');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('tanggal_mulai');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};
