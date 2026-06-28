<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('monitorings', function (Blueprint $table) {
            $table->string('follow_up_type', 20)->nullable()->after('status');
            $table->foreignId('follow_up_dokter_id')->nullable()->constrained('dokters')->nullOnDelete()->after('follow_up_type');
            $table->date('follow_up_tanggal')->nullable()->after('follow_up_dokter_id');
            $table->string('follow_up_status', 20)->nullable()->after('follow_up_tanggal');
            $table->text('follow_up_rs_tujuan')->nullable()->after('follow_up_status');
            $table->text('follow_up_alasan_rujukan')->nullable()->after('follow_up_rs_tujuan');
            $table->timestamp('follow_up_selesai_at')->nullable()->after('follow_up_alasan_rujukan');
        });
    }

    public function down(): void
    {
        Schema::table('monitorings', function (Blueprint $table) {
            $table->dropColumn([
                'follow_up_type',
                'follow_up_dokter_id',
                'follow_up_tanggal',
                'follow_up_status',
                'follow_up_rs_tujuan',
                'follow_up_alasan_rujukan',
                'follow_up_selesai_at',
            ]);
        });
    }
};
