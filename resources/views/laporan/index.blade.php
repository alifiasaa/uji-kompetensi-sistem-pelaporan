@extends('layouts.master')

@section('title', 'Daftar Laporan')

@section('content')

<div class="card">
    <div class="card-header">
        <a href="{{ route('laporan.create') }}"
           class="btn btn-primary">
            Tambah Laporan
        </a>
    </div>

    <div class="card-body">

        <table id="tabel-laporan"
       class="table table-bordered">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                    <th>Foto</th>
                </tr>
            </thead>

            <tbody>

@foreach($laporans as $laporan)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $laporan->judul }}</td>
    <td>{{ $laporan->lokasi }}</td>
    <td>{{ $laporan->status }}</td>
    <td>
@if($laporan->foto)
    <img src="{{ asset('storage/'.$laporan->foto) }}"
         width="100">
@endif
</td>

    <td>
        <a href="{{ route('laporan.edit', $laporan->id) }}"
           class="btn btn-warning btn-sm">
            Edit
        </a>

        <form action="{{ route('laporan.destroy', $laporan->id) }}"
              method="POST"
              style="display:inline">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger btn-sm">
                Hapus
            </button>

        </form>
    </td>

</tr>
@endforeach

</tbody>

        </table>

    </div>
</div>

@endsection