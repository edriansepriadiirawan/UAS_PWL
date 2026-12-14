@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Detail Transaksi Peminjaman</h3>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Nama Peminjam:</strong> {{ $transaksi->user->name }}<br>
                    <strong>Email:</strong> {{ $transaksi->user->email }}<br>
                    <strong>Peran:</strong> {{ ucfirst($transaksi->user->peran) }}
                </div>
                <div class="col-md-6">
                    <strong>Peralatan:</strong> {{ $transaksi->peralatan->nama_alat }}<br>
                    <strong>Kode Alat:</strong> {{ $transaksi->peralatan->kode_alat }}<br>
                    <strong>Kategori:</strong> {{ $transaksi->peralatan->kategori }}
                </div>
            </div>
            <hr>
            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>Jumlah:</strong> {{ $transaksi->jumlah }}
                </div>
                <div class="col-md-4">
                    <strong>Tanggal Pinjam:</strong> {{ $transaksi->tanggal_pinjam->format('d/m/Y') }}
                </div>
                <div class="col-md-4">
                    <strong>Tanggal Kembali:</strong> {{ $transaksi->tanggal_kembali ? $transaksi->tanggal_kembali->format('d/m/Y') : 'Belum dikembalikan' }}
                </div>
            </div>
            <div class="mb-3">
                <strong>Status:</strong>
                <span class="badge {{ $transaksi->status === 'dipinjam' ? 'bg-primary' : 'bg-success' }} ms-2">
                    {{ ucfirst($transaksi->status) }}
                </span>
            </div>

            @if ($transaksi->status === 'dipinjam')
                <div class="mt-3">
                    <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning">Proses Pengembalian</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection