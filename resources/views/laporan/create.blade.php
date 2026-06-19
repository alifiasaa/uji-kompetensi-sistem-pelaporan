@extends('layouts.master')

@section('title', 'Buat Laporan')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Laporan Jalan Rusak</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('laporan.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Judul</label>
                <input type="text"
                       name="judul"
                       class="form-control">
            </div>

            <div class="form-group">
                <label>Lokasi</label>
                <input type="text"
                       name="lokasi"
                       class="form-control">
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Foto</label>
                <input type="file"
                       name="foto"
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

        </form>

    </div>
</div>

@endsection