<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DokumenPasien extends Model
{
    protected $table = 'dokumen_pasien';

    protected $fillable = [
        'pasien_id',
        'uploaded_by',
        'nama_file',
        'path',
        'tipe_dokumen',
        'mime_type',
        'ukuran_file',
        'keterangan',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function url(): string
    {
        return Storage::url($this->path);
    }
}
