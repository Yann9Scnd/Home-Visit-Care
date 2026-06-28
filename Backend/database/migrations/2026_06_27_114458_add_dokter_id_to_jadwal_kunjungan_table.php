<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_kunjungan', function (Blueprint $table) {
            $table->foreignId('dokter_id')->nullable()->after('petugas_id')->constrained('dokters')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_kunjungan', function (Blueprint $table) {
            $table->dropForeign(['dokter_id']);
            $table->dropColumn('dokter_id');
        });
    }
};
