@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1>Dashboard Perpustakaan</h1>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <h6>Total Buku</h6>
                <h2>{{ $totalBuku }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <h6>Buku Tersedia</h6>
                <h2>{{ $bukuTersedia }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body">
                <h6>Buku Habis</h6>
                <h2>{{ $bukuHabis }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <h5>5 Buku Terbaru</h5>
        <ul>
            @foreach($latestBuku as $buku)
                <li>{{ $buku->judul }} - {{ $buku->pengarang }}</li>
            @endforeach
        </ul>
    </div>
    <div class="col-md-6">
        <h5>5 Anggota Terbaru</h5>
        <ul>
            @foreach($latestAnggota as $anggota)
                <li>{{ $anggota->nama }} - {{ $anggota->status }}</li>
            @endforeach
        </ul>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('buku.index') }}" class="btn btn-primary">Kelola Buku</a>
    <a href="{{ route('anggota.index') }}" class="btn btn-success">Kelola Anggota</a>
    <a href="#" class="btn btn-info">Transaksi</a>
</div>
@endsection