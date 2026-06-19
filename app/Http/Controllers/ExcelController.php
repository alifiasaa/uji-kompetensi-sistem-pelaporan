<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelType;
use Illuminate\Http\Request;
use App\Imports\LaporanImport;

class ExcelController extends Controller
{
    public function export()
    {
        return Excel::download(
            new LaporanExport,
            'laporan.xlsx'
        );
    }

    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,csv,xls'
    ]);

    Excel::import(
        new LaporanImport,
        $request->file('file'),
        null,
        ExcelType::XLSX
    );

    

    return back();
}
}