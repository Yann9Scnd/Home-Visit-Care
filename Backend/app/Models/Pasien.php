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
        'nomor_hp_keluarga',
        'kategori_pasien',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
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

    // Helper: status terakhir (ambil monitoring paling baru)
    public function statusTerakhir(): ?string
    {
        return $this->monitorings()->latest('tanggal_monitoring')->value('status');
    }
}
