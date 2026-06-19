<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportPdfController extends Controller
{
    public function export()
    {
        $laporans = Laporan::all();

        $pdf = Pdf::loadView(
            'admin.pdf.laporan',
            compact('laporans')
        );

        return $pdf->download(
            'laporan-jalan-rusak.pdf'
        );
    }
}