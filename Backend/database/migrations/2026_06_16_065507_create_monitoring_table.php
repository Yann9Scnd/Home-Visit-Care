<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitorings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->foreignId('petugas_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_monitoring');
            $table->string('tekanan_darah', 10);   // e.g. "120/80"
            $table->decimal('suhu_tubuh', 4, 1);
            $table->text('keluhan')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->text('rekomendasi')->nullable();
            $table->enum('status', ['stabil', 'perlu_kontrol', 'perlu_rujukan'])->default('stabil');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitorings');
    }
};
