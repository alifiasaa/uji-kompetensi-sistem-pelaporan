@extends('layouts.masyarakat')

@section('title', 'Dashboard Masyarakat')

@section('content')

<div class="row">

    <div class="col-lg-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $total }}</h3>
                <p>Total Laporan</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $menunggu }}</h3>
                <p>Menunggu</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
    <div class="small-box bg-primary">
        <div class="inner">
            <h3>{{ $diproses }}</h3>
            <p>Diproses</p>
        </div>
    </div>
</div>

    <div class="col-lg-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $selesai }}</h3>
                <p>Selesai</p>
            </div>
        </div>
    </div>

</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Laporan Terbaru</h3>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($laporanTerbaru as $laporan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $laporan->judul }}</td>
                    <td>{{ $laporan->status }}</td>
                    <td>{{ $laporan->created_at->format('d-m-Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada laporan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection