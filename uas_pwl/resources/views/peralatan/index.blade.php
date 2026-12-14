@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Peralatan Laboratorium</h3>
        <a href="{{ route('peralatan.create') }}" class="btn btn-primary">Tambah Peralatan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table id="peralatanTable" class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Alat</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Kondisi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($peralatan as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kode_alat }}</td>
                        <td>{{ $item->nama_alat }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td class="text-center">{{ $item->stok }}</td>
                        <td class="text-center">
                            <span class="badge {{ $item->kondisi === 'baik' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst(str_replace('_', ' ', $item->kondisi)) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('peralatan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('peralatan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#peralatanTable').DataTable();
    });
</script>
@endpush