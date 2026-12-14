<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\TransaksiPeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $totalPeralatan = \App\Models\Peralatan::count();
    $totalDipinjam = \App\Models\TransaksiPeminjaman::where('status', 'dipinjam')->count();
    $totalDikembalikan = \App\Models\TransaksiPeminjaman::where('status', 'dikembalikan')->count();

    return view('dashboard', compact('totalPeralatan', 'totalDipinjam', 'totalDikembalikan'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Peralatan - Hanya Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('peralatan', PeralatanController::class);
});

// Transaksi Peminjaman - Admin & Anggota
Route::middleware(['auth'])->group(function () {
    Route::resource('transaksi', TransaksiPeminjamanController::class);
    Route::get('/transaksi/pdf', [TransaksiPeminjamanController::class, 'pdf'])->name('transaksi.pdf');
});

require __DIR__.'/auth.php';
