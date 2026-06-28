<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pasien',
        'nama_pasien',
        'nik_dummy',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'latitude',
        'longitude',
        'nomor_hp_keluarga',
        'kategori_pasien',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'latitude'      => 'decimal:7',
        'longitude'     => 'decimal:7',
    ];

    // Relasi: satu pasien punya banyak monitoring
    public function monitorings()
    {
        return $this->hasMany(Monitoring::class);
    }

    // Relasi: satu pasien punya banyak jadwal
    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }

    // Relasi: satu pasien punya banyak konsultasi
    public function konsultasis()
    {
        return $this->hasMany(Konsultasi::class);
    }

    // Helper: status terakhir (ambil monitoring paling baru)
    public function statusTerakhir(): ?string
    {
        return $this->monitorings()->latest('tanggal_monitoring')->value('status');
    }

    // Helper: apakah punya koordinat?
    public function punyaKoordinat(): bool
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }
}
