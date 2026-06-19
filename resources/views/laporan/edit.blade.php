@extends('layouts.master')

@section('title','Edit Laporan')

@section('content')

<form action="{{ route('laporan.update',$laporan->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Judul</label>
        <input type="text"
               name="judul"
               class="form-control"
               value="{{ $laporan->judul }}">
    </div>

    <div class="form-group">
        <label>Lokasi</label>
        <input type="text"
               name="lokasi"
               class="form-control"
               value="{{ $laporan->lokasi }}">
    </div>

    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control">{{ $laporan->deskripsi }}</textarea>
    </div>

    <div class="form-group">
    <label>Foto Lama</label><br>

    @if($laporan->foto)
        <img src="{{ asset('storage/'.$laporan->foto) }}"
             width="150">
    @else
        Tidak ada foto
    @endif
</div>

<div class="form-group">
    <label>Ganti Foto</label>
    <input type="file"
           name="foto"
           class="form-control">
</div>

    <button class="btn btn-primary">
        Update
    </button>

</form>

@endsection