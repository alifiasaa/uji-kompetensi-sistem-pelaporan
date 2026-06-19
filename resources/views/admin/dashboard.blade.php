@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

<div class="row">

    <div class="col-lg-3">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $total }}</h3>
                <p>Total Laporan</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $menunggu }}</h3>
                <p>Menunggu</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $diproses }}</h3>
                <p>Diproses</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $selesai }}</h3>
                <p>Selesai</p>
            </div>
        </div>
    </div>

</div>

@endsection