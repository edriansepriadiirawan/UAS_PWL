<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPeminjaman;
use App\Models\Peralatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiPeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->peran === 'admin') {
            $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])->latest()->get();
        } else {
            $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        }
        return view('transaksi.index', compact('transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $peralatan = Peralatan::where('stok', '>', 0)->where('kondisi', 'baik')->get();
        return view('transaksi.create', compact('peralatan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'peralatan_id' => 'required|exists:peralatan,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $peralatan = Peralatan::findOrFail($request->peralatan_id);

        if ($peralatan->stok < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $peralatan->stok]);
        }

        $peralatan->decrement('stok', $request->jumlah);

        TransaksiPeminjaman::create([
            'user_id' => Auth::id(),
            'peralatan_id' => $request->peralatan_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'dipinjam',
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Peminjaman berhasil diajukan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])->findOrFail($id);

        // Authorization: anggota hanya bisa lihat milik sendiri
        if (Auth::user()->peran === 'anggota' && $transaksi->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     * Hanya untuk pengembalian (update status & tanggal_kembali)
     */
    public function edit(string $id)
    {
        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])->findOrFail($id);

        if ($transaksi->status === 'dikembalikan') {
            return redirect()->route('transaksi.index')
                ->with('error', 'Transaksi sudah dikembalikan.');
        }

        return view('transaksi.edit', compact('transaksi'));
    }

    /**
     * Update the specified resource in storage.
     * Proses pengembalian: update status, tanggal_kembali, dan tambah stok
     */
    public function update(Request $request, string $id)
    {
        $transaksi = TransaksiPeminjaman::with('peralatan')->findOrFail($id);

        if ($transaksi->status === 'dikembalikan') {
            return redirect()->route('transaksi.index')
                ->with('error', 'Transaksi sudah dikembalikan.');
        }

        $request->validate([
            'tanggal_kembali' => 'required|date|after_or_equal:' . $transaksi->tanggal_pinjam,
        ]);

        // Kembalikan stok
        $peralatan = $transaksi->peralatan;
        $peralatan->increment('stok', $transaksi->jumlah);

        $transaksi->update([
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dikembalikan',
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Pengembalian berhasil dicatat!');
    }

    /**
     * Remove the specified resource from storage.
     * Hanya admin yang bisa hapus, dan hanya jika status dipinjam
     */
    public function destroy(string $id)
    {
        $transaksi = TransaksiPeminjaman::findOrFail($id);

        if ($transaksi->status === 'dikembalikan') {
            return redirect()->route('transaksi.index')
                ->with('error', 'Tidak bisa menghapus transaksi yang sudah dikembalikan.');
        }

        // Kembalikan stok jika dihapus saat dipinjam
        $peralatan = $transaksi->peralatan;
        $peralatan->increment('stok', $transaksi->jumlah);

        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus dan stok dikembalikan!');
    }

    /**
     * Export laporan PDF
     */
    public function pdf()
    {
        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])->latest()->get();
        $pdf = Pdf::loadView('transaksi.pdf', compact('transaksi'))
            ->setPaper('a4', 'landscape');
        return $pdf->stream('Laporan_Peminjaman_' . date('Y-m-d') . '.pdf');
    }
}
