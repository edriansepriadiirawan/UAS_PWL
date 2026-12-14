@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Dashboard Sistem Peminjaman Peralatan Lab</h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <h4 class="text-primary">{{ $totalPeralatan ?? 0 }}</h4>
                                <small class="text-muted">Total Peralatan</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <h4 class="text-warning">{{ $totalDipinjam ?? 0 }}</h4>
                                <small class="text-muted">Sedang Dipinjam</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <h4 class="text-success">{{ $totalDikembalikan ?? 0 }}</h4>
                                <small class="text-muted">Sudah Dikembalikan</small>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <p class="text-muted">Selamat datang, <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->peran) }})</p>
                    <div class="d-flex gap-2">
                        @if (auth()->user()->peran === 'admin')
                            <a href="{{ route('peralatan.index') }}" class="btn btn-primary">Kelola Peralatan</a>
                        @endif
                        <a href="{{ route('transaksi.index') }}" class="btn btn-success">Lihat Transaksi</a>
                        <a href="{{ route('transaksi.create') }}" class="btn btn-info text-white">Pinjam Alat</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
