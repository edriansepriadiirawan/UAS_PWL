@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Transaksi Peminjaman</h3>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Pinjam Alat</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table id="transaksiTable" class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Peralatan</th>
                        <th class="text-center">Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksi as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->peralatan->nama_alat }} ({{ $item->peralatan->kode_alat }})</td>
                        <td class="text-center">{{ $item->jumlah }}</td>
                        <td>{{ $item->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $item->tanggal_kembali ? $item->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                        <td class="text-center">
                            <span class="badge {{ $item->status === 'dipinjam' ? 'bg-primary' : 'bg-success' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('transaksi.show', $item->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            @if ($item->status === 'dipinjam')
                                <a href="{{ route('transaksi.edit', $item->id) }}" class="btn btn-sm btn-warning">Kembalikan</a>
                                <form action="{{ route('transaksi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('transaksi.pdf') }}" target="_blank" class="btn btn-danger">Export PDF</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#transaksiTable').DataTable();
    });
</script>
@endpush