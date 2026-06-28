<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $fillable = [
        'nama_dokter',
        'sip',
        'spesialisasi',
        'nomor_hp',
        'alamat',
    ];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}
