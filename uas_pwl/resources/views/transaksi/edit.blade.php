@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header">
            <h3>Proses Pengembalian Peralatan</h3>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="alert alert-info">
                <strong>Peralatan:</strong> {{ $transaksi->peralatan->nama_alat }} ({{ $transaksi->peralatan->kode_alat }})<br>
                <strong>Peminjam:</strong> {{ $transaksi->user->name }}<br>
                <strong>Jumlah Dipinjam:</strong> {{ $transaksi->jumlah }}<br>
                <strong>Tanggal Pinjam:</strong> {{ $transaksi->tanggal_pinjam->format('d/m/Y') }}
            </div>

            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                    <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali', date('Y-m-d')) }}" min="{{ $transaksi->tanggal_pinjam->format('Y-m-d') }}" required>
                    @error('tanggal_kembali')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Konfirmasi Pengembalian</button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection