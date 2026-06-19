@extends('layouts.admin')

@section('title','Tambah Progress')

@section('content')

<form action="{{ route('admin.progress.store') }}"
      method="POST">

@csrf

<div class="form-group">

    <label>Laporan</label>

    <select
        name="laporan_id"
        class="form-control">

        @foreach($laporans as $laporan)

        <option value="{{ $laporan->id }}">
            {{ $laporan->judul }}
        </option>

        @endforeach

    </select>

</div>

<div class="form-group">

    <label>Keterangan</label>

    <textarea
        name="keterangan"
        class="form-control"></textarea>

</div>

<div class="form-group">

    <label>Status</label>

    <select
        name="status"
        class="form-control">

        <option>Diproses</option>
        <option>Selesai</option>

    </select>

</div>

<button class="btn btn-primary">
    Simpan
</button>

</form>

@endsection