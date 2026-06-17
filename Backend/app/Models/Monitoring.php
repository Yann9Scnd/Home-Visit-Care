<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monitoring extends Model
{
    use HasFactory;

    protected $fillable = [
        'pasien_id',
        'petugas_id',
        'tanggal_monitoring',
        'tekanan_darah',
        'suhu_tubuh',
        'keluhan',
        'catatan_petugas',
        'rekomendasi',
        'status',       // stabil | perlu_kontrol | perlu_rujukan
    ];

    protected $casts = [
        'tanggal_monitoring' => 'date',
        'suhu_tubuh'         => 'float',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
