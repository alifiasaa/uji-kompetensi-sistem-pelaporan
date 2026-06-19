<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Laporan;
use App\Models\User;

class Penugasan extends Model
{
    protected $fillable = [
        'laporan_id',
        'petugas_id'
    ];

    // Relasi ke laporan
    public function laporan()
    {
        return $this->belongsTo(Laporan::class);
    }

    // Relasi ke user (petugas)
    public function petugas()
    {
        return $this->belongsTo(
            User::class,
            'petugas_id'
        );
    }
}