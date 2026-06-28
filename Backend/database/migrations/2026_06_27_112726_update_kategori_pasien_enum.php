<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE pasiens MODIFY kategori_pasien ENUM('lansia','hipertensi','diabetes','post_stroke','hamil','anak','bayi','pasca_rawat','lainnya') NOT NULL DEFAULT 'lainnya'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pasiens MODIFY kategori_pasien ENUM('lansia','hipertensi','diabetes','pasca_rawat','lainnya') NOT NULL DEFAULT 'lainnya'");
    }
};
