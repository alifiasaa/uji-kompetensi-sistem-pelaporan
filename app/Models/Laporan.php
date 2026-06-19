<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\ProgressLaporan;

class Laporan extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'lokasi',
        'deskripsi',
        'foto',
        'status'
    ];

    public function progress()
{
    return $this->hasMany(
        ProgressLaporan::class,
        'laporan_id'
    );
}
}