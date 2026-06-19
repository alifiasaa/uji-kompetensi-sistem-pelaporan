@extends('layouts.admin')

@section('title','Data Laporan')

@section('content')

<div class="card-header mb-3">

    <a href="{{ route('laporan.pdf') }}" class="btn btn-danger">
        Export PDF
    </a>

    <a href="{{ route('laporan.excel') }}" class="btn btn-success">
        Export Excel
    </a>

    <form action="{{ route('laporan.import') }}"
          method="POST"
          enctype="multipart/form-data"
          style="display:inline">

        @csrf

        <input type="file" name="file">

        <button class="btn btn-primary">
            Import Excel
        </button>

    </form>

</div>

<table class="table table-bordered">

    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Aksi</th>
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
                <a href="{{ route('admin.laporan.edit',$laporan->id) }}"
                   class="btn btn-warning">
                    Ubah Status
                </a>
            </td>
        </tr>
        @endforeach

    </tbody>

</table>

@endsection