<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class AdminLaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::latest()->get();

        return view(
            'admin.laporan.index',
            compact('laporans')
        );
    }

    public function edit($id)
    {
        $laporan = Laporan::findOrFail($id);

        return view(
            'admin.laporan.edit',
            compact('laporan')
        );
    }

    public function update(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);

        $laporan->update([
            'status' => $request->status
        ]);

        return redirect()
            ->route('admin.laporan');
    }
}