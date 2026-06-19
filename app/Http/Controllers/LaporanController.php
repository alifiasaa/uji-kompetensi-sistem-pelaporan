<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $laporans = Laporan::latest()->get();

    return view(
        'laporan.index',
        compact('laporans')
    );
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return view('laporan.create');
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $foto = null;

    if($request->hasFile('foto'))
    {
        $foto = $request->file('foto')
            ->store('laporan','public');
    }

    Laporan::create([
        'user_id' => 1,
        'judul' => $request->judul,
        'lokasi' => $request->lokasi,
        'deskripsi' => $request->deskripsi,
        'foto' => $foto,
        'status' => 'Menunggu'
    ]);

    return redirect()
        ->route('laporan.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $laporan = Laporan::findOrFail($id);

    return view(
        'laporan.edit',
        compact('laporan')
    );
}

    /**
     * Update the specified resource in storage.
     */
    

    public function update(Request $request, string $id)
{
    $laporan = Laporan::findOrFail($id);

    $data = [
        'judul' => $request->judul,
        'lokasi' => $request->lokasi,
        'deskripsi' => $request->deskripsi,
    ];

    if ($request->hasFile('foto')) {

        if ($laporan->foto) {
            Storage::disk('public')
                ->delete($laporan->foto);
        }

        $data['foto'] = $request
            ->file('foto')
            ->store('laporan', 'public');
    }

    $laporan->update($data);

    return redirect()
        ->route('laporan.index');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $laporan = Laporan::findOrFail($id);

    $laporan->delete();

    return redirect()
        ->route('laporan.index');
}
}
