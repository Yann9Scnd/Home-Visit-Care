<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal_kunjungan';

    protected $fillable = [
        'pasien_id',
        'petugas_id',
        'dokter_id',
        'monitoring_id',
        'tanggal_kunjungan',
        'jam_mulai',
        'jam_selesai',
        'jenis_kunjungan',
        'status_jadwal',
        'catatan',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    public function monitoring()
    {
        return $this->belongsTo(Monitoring::class, 'monitoring_id');
    }
}
