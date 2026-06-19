<?php

namespace App\Http\Controllers;

use App\Models\Laporan;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $total = Laporan::count();

        $menunggu = Laporan::where('status','Menunggu')->count();

        $diproses = Laporan::where('status','Diproses')->count();

        $selesai = Laporan::where('status','Selesai')->count();

        return view('admin.dashboard',compact(
            'total',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }
}