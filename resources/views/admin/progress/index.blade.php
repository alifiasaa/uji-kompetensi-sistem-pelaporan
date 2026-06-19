@extends('layouts.admin')

@section('title','Progress Laporan')

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('admin.progress.create') }}"
           class="btn btn-primary">

            Tambah Progress

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Laporan</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @foreach($progress as $item)

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->laporan_id }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>{{ $item->status }}</td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection