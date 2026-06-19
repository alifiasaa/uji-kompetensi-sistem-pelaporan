<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Laporan;

class ProgressLaporan extends Model
{
    protected $fillable = [
        'laporan_id',
        'keterangan',
        'foto',
        'status'
    ];

    public function laporan()
{
    return $this->belongsTo(
        Laporan::class,
        'laporan_id'
    );
}
}