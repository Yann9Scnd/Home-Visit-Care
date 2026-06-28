<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    protected $fillable = [
        'pasien_id',
        'pesan',
        'status',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }
}
