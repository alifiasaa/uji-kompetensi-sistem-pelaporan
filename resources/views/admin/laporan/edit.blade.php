@extends('layouts.master')

@section('title','Verifikasi Laporan')

@section('content')

<form action="{{ route('admin.laporan.update',$laporan->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="form-group">

        <label>Status</label>

        <select
            name="status"
            class="form-control">

            <option value="Menunggu">Menunggu</option>

            <option value="Diproses">Diproses</option>

            <option value="Selesai">Selesai</option>

            <option value="Ditolak">Ditolak</option>

        </select>

    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

</form>

@endsection