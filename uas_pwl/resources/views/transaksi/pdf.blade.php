<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Peralatan Laboratorium</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: center; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .badge-dipinjam { background: #0d6efd; color: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; }
        .badge-dikembalikan { background: #198754; color: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; }
        .footer { margin-top: 20px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Peminjaman Peralatan Laboratorium</h2>
        <p>Universitas Kristen Duta Wacana - Fakultas Teknologi Informasi</p>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Nama Peminjam</th>
                <th>Peralatan</th>
                <th>Kategori</th>
                <th style="width: 60px;">Jumlah</th>
                <th style="width: 80px;">Tgl Pinjam</th>
                <th style="width: 80px;">Tgl Kembali</th>
                <th style="width: 80px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="text-left">{{ $item->user->name }}</td>
                <td class="text-left">{{ $item->peralatan->nama_alat }} ({{ $item->peralatan->kode_alat }})</td>
                <td class="text-left">{{ $item->peralatan->kategori }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>{{ $item->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $item->tanggal_kembali ? $item->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                <td>
                    @if ($item->status === 'dipinjam')
                        <span class="badge-dipinjam">Dipinjam</span>
                    @else
                        <span class="badge-dikembalikan">Dikembalikan</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total Transaksi: {{ $transaksi->count() }}</p>
        <p>Dicetak oleh: {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->peran) }})</p>
    </div>
</body>
</html>