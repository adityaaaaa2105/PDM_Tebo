<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ranting', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabang_id')->constrained('cabang')->cascadeOnDelete();
            $table->string('nama', 120);
            $table->string('ketua', 120);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ranting');
    }
};
