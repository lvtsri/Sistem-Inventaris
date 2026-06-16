<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Supplier;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'total_barang' => Barang::count(),
            'total_supplier' => Supplier::count(),
            'total_transaksi_masuk' => TransaksiMasuk::count(),
            'total_transaksi_keluar' => TransaksiKeluar::count(),
            'barang_terbaru' => Barang::latest()->take(5)->get()
        ]);
    }
}