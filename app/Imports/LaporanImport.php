<?php

namespace App\Imports;

use App\Models\Laporan;
use Maatwebsite\Excel\Concerns\ToModel;


class LaporanImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
{
    return new Laporan([
        'judul' => $row[0],
        'lokasi' => $row[1],
        'deskripsi' => $row[2],
        'status' => $row[3]
    ]);
}
}
