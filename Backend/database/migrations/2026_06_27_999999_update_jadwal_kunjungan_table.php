<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_kunjungan', function (Blueprint $table) {
            if (!Schema::hasColumn('jadwal_kunjungan', 'jenis_kunjungan')) {
                $table->string('jenis_kunjungan', 100)->nullable()->after('jam_selesai');
            }
            if (Schema::hasColumn('jadwal_kunjungan', 'status') && !Schema::hasColumn('jadwal_kunjungan', 'status_jadwal')) {
                $table->renameColumn('status', 'status_jadwal');
            }
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_kunjungan', function (Blueprint $table) {
            $table->dropColumn('jenis_kunjungan');
            if (Schema::hasColumn('jadwal_kunjungan', 'status_jadwal') && !Schema::hasColumn('jadwal_kunjungan', 'status')) {
                $table->renameColumn('status_jadwal', 'status');
            }
        });
    }
};
