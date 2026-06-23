<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {
            $table->date('tanggal_lahir')->nullable()->change();
            $table->string('jenis_kelamin', 1)->nullable()->change();
            $table->text('alamat')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {
            $table->date('tanggal_lahir')->nullable(false)->change();
            $table->string('jenis_kelamin', 1)->nullable(false)->change();
            $table->text('alamat')->nullable(false)->change();
        });
    }
};
