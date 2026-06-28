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
        'status',
        'follow_up_type',
        'follow_up_dokter_id',
        'follow_up_tanggal',
        'follow_up_status',
        'follow_up_rs_tujuan',
        'follow_up_alasan_rujukan',
        'follow_up_selesai_at',
    ];

    protected $casts = [
        'tanggal_monitoring' => 'date',
        'follow_up_tanggal' => 'date',
        'follow_up_selesai_at' => 'datetime',
        'suhu_tubuh' => 'float',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function followUpDokter()
    {
        return $this->belongsTo(Dokter::class, 'follow_up_dokter_id');
    }

    public function jadwal()
    {
        return $this->hasOne(Jadwal::class, 'monitoring_id');
    }

    public function statusBadge(): array
    {
        if ($this->status === 'stabil') {
            return ['label' => 'Stabil', 'class' => 'bg-secondary text-white'];
        }

        if ($this->status === 'perlu_kontrol') {
            return match ($this->follow_up_status) {
                'selesai' => ['label' => 'Kontrol Selesai', 'class' => 'bg-surface-container text-on-surface-variant'],
                'batal'   => ['label' => 'Kontrol Batal', 'class' => 'bg-error-container text-on-error-container'],
                default   => ['label' => 'Perlu Kontrol', 'class' => 'bg-warning text-dark'],
            };
        }

        if ($this->status === 'perlu_rujukan') {
            return match ($this->follow_up_status) {
                'selesai' => ['label' => 'Rujukan Selesai', 'class' => 'bg-surface-container text-on-surface-variant'],
                'batal'   => ['label' => 'Rujukan Batal', 'class' => 'bg-error-container text-on-error-container'],
                default   => ['label' => 'Perlu Rujukan', 'class' => 'bg-danger text-white'],
            };
        }

        return ['label' => ucfirst(str_replace('_', ' ', $this->status)), 'class' => 'bg-surface-container text-on-surface-variant'];
    }
}
