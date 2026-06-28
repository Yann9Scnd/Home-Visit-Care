<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_kunjungan', function (Blueprint $table) {
            $table->foreignId('monitoring_id')->nullable()->constrained('monitorings')->nullOnDelete()->after('dokter_id');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_kunjungan', function (Blueprint $table) {
            $table->dropForeign(['monitoring_id']);
            $table->dropColumn('monitoring_id');
        });
    }
};
