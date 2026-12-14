<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peralatan extends Model
{
    use HasFactory;

    protected $table = 'peralatan';

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori',
        'stok',
        'kondisi',
    ];

    protected $casts = [
        'stok' => 'integer',
    ];

    public function transaksiPeminjaman()
    {
        return $this->hasMany(TransaksiPeminjaman::class, 'peralatan_id');
    }
}
