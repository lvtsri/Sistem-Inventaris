<?php

namespace App\Http\Controllers;

use App\Models\TransaksiMasuk;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Supplier;

class TransaksiMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $transaksi = TransaksiMasuk::with([
            'barang',
            'supplier'
        ])->latest('tanggal_masuk')->get();

        return view(
            'transaksi_masuk.index',
            [
                'transaksi' => $transaksi,

                'total_transaksi' =>
                    TransaksiMasuk::count(),

                'total_barang_masuk' =>
                    TransaksiMasuk::sum('jumlah'),

                'total_pembelian' =>
                    TransaksiMasuk::selectRaw(
                        'SUM(jumlah * harga_beli) as total'
                    )->value('total')
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view(
            'transaksi_masuk.create',
            [
                'barang' => Barang::all(),
                'supplier' => Supplier::all()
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
            'id_supplier' => 'required',
            'jumlah' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric',
            'tanggal_masuk' => 'required'
        ]);

        TransaksiMasuk::create([
            'id_barang' => $request->id_barang,
            'id_supplier' => $request->id_supplier,
            'jumlah' => $request->jumlah,
            'harga_beli' => $request->harga_beli,
            'tanggal_masuk' => $request->tanggal_masuk
        ]);

        $barang = Barang::findOrFail(
            $request->id_barang
        );

        $barang->stok += $request->jumlah;

        $barang->save();

        return redirect()
            ->route('transaksi-masuk.index')
            ->with(
                'success',
                'Transaksi berhasil ditambahkan'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(TransaksiMasuk $transaksiMasuk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TransaksiMasuk $transaksi_masuk)
    {
        return view(
            'transaksi_masuk.edit',
            [
                'transaksi' => $transaksi_masuk,
                'barang' => Barang::all(),
                'supplier' => Supplier::all()
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TransaksiMasuk $transaksiMasuk)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        TransaksiMasuk $transaksi_masuk
    )
    {
        $barang = $transaksi_masuk->barang;

        $barang->stok -= $transaksi_masuk->jumlah;

        $barang->save();

        $transaksi_masuk->delete();

        return redirect()
            ->route('transaksi-masuk.index')
            ->with(
                'success',
                'Data berhasil dihapus'
            );
    }
}
