<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peralatan = Peralatan::latest()->get();
        return view('peralatan.index', compact('peralatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peralatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_alat' => 'required|string|max:50|unique:peralatan,kode_alat',
            'nama_alat' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,rusak_ringan',
        ]);

        Peralatan::create($request->all());

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peralatan = Peralatan::findOrFail($id);
        return view('peralatan.edit', compact('peralatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $peralatan = Peralatan::findOrFail($id);

        $request->validate([
            'kode_alat' => 'required|string|max:50|unique:peralatan,kode_alat,' . $id,
            'nama_alat' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,rusak_ringan',
        ]);

        $peralatan->update($request->all());

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peralatan = Peralatan::findOrFail($id);
        $peralatan->delete();

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil dihapus!');
    }
}
