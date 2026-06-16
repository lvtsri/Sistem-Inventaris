<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;
use App\Imports\BarangImport;
use Maatwebsite\Excel\Facades\Excel;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::with('kategori')
            ->latest()
            ->get();

        return view('barang.index', [
            'barang' => $barang,

            // Card
            'total_barang' => Barang::count(),
            'total_kategori' => Kategori::count(),
            'total_stok' => Barang::sum('stok'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang.create', [
            'kategori' => Kategori::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'id_kategori' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|numeric',
            'satuan' => 'required'
        ]);

        Barang::create($validated);

        return redirect()
            ->route('barang.index')
            ->with(
                'success',
                'Barang berhasil ditambahkan'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        return view('barang.edit', [
            'barang' => $barang,
            'kategori' => Kategori::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'id_kategori' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|numeric',
            'satuan' => 'required'
        ]);

        $barang->update($validated);

        return redirect()
            ->route('barang.index')
            ->with(
                'success',
                'Barang berhasil diperbarui'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()
            ->route('barang.index')
            ->with(
                'success',
                'Barang berhasil dihapus'
            );
    }

    public function importForm()
    {
        return view('barang.import');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(
            new BarangImport,
            $request->file('file')
        );

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data berhasil diimport');
    }
}
