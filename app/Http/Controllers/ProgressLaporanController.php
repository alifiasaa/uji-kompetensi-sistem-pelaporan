<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProgressLaporan;
use App\Models\Laporan;

class ProgressLaporanController extends Controller
{
    public function index()
    {
        $progress = ProgressLaporan::latest()->get();

        return view(
            'admin.progress.index',
            compact('progress')
        );
    }

    public function create()
    {
        $laporans = Laporan::all();

        return view(
            'admin.progress.create',
            compact('laporans')
        );
    }

    public function store(Request $request)
{
    $request->validate([
        'laporan_id' => 'required',
        'keterangan' => 'required',
        'status' => 'required'
    ]);

    ProgressLaporan::create([
        'laporan_id' => $request->laporan_id,
        'keterangan' => $request->keterangan,
        'status' => $request->status
    ]);

    $laporan = Laporan::findOrFail(
        $request->laporan_id
    );

    $laporan->update([
        'status' => $request->status
    ]);

    return redirect()
        ->route('admin.progress');
}
}