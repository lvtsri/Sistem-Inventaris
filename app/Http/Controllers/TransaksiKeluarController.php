<?php

namespace App\Http\Controllers;

use App\Models\TransaksiKeluar;
use Illuminate\Http\Request;
use App\Models\Barang;

class TransaksiKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksi = TransaksiKeluar::with('barang')
            ->latest('tanggal_keluar')
            ->get();

        return view(
            'transaksi_keluar.index',
            [
                'transaksi' => $transaksi,

                // Card
                'total_transaksi' =>
                    TransaksiKeluar::count(),

                'total_barang_keluar' =>
                    TransaksiKeluar::sum('jumlah'),

                'total_barang' =>
                    Barang::count(),

                'total_pengeluaran' =>
                    TransaksiKeluar::sum('jumlah')
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view(
            'transaksi_keluar.create',
            [
                'barang' => Barang::all()
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_keluar' => 'required',
            'tujuan' => 'required'
        ]);

        $barang = Barang::findOrFail(
            $request->id_barang
        );

        if ($request->jumlah > $barang->stok)
        {
            return back()
                ->with(
                    'error',
                    'Stok tidak mencukupi'
                );
        }

        TransaksiKeluar::create([
            'id_barang' => $request->id_barang,
            'jumlah' => $request->jumlah,
            'tanggal_keluar' => $request->tanggal_keluar,
            'tujuan' => $request->tujuan,
            'keterangan' => $request->keterangan
        ]);

        $barang->stok -= $request->jumlah;

        $barang->save();

        return redirect()
            ->route('transaksi-keluar.index')
            ->with(
                'success',
                'Transaksi berhasil ditambahkan'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(TransaksiKeluar $transaksiKeluar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TransaksiKeluar $transaksiKeluar)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TransaksiKeluar $transaksiKeluar)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TransaksiKeluar $transaksi_keluar)
    {
        $barang = $transaksi_keluar->barang;

        $barang->stok += $transaksi_keluar->jumlah;

        $barang->save();

        $transaksi_keluar->delete();

        return redirect()
            ->route('transaksi-keluar.index')
            ->with(
                'success',
                'Data berhasil dihapus'
            );
    }
}
