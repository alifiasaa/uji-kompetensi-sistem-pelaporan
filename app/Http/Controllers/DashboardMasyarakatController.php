<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;

class DashboardMasyarakatController extends Controller
{
    public function index()
{
    $total = Laporan::count();

    $menunggu = Laporan::where('status', 'Menunggu')->count();

    $diproses = Laporan::where('status', 'Diproses')->count();

    $selesai = Laporan::where('status', 'Selesai')->count();

    $laporanTerbaru = Laporan::latest()
        ->take(5)
        ->get();

    return view('masyarakat.dashboard', compact(
        'total',
        'menunggu',
        'diproses',
        'selesai',
        'laporanTerbaru'
    ));
}
}