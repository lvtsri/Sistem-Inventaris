<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\StokExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Mail\LaporanStokMail;
use Illuminate\Support\Facades\Mail;

class LaporanController extends Controller
{
    // Laporan
    public function stok()
    {
        $barang = Barang::orderBy(
            'id_barang',
            'desc'
        )->get();

        return view(
            'laporan.stok',
            [
                'barang' => $barang,

                'total_barang'
                    => Barang::count(),

                'total_stok'
                    => Barang::sum('stok'),

                'total_nilai'
                    => Barang::selectRaw(
                        'SUM(stok * harga) as total'
                    )
                    ->value('total')
            ]
        );
    }

    public function masuk()
    {
        return view('laporan.masuk', [
            'transaksi' =>
                TransaksiMasuk::with([
                    'barang',
                    'supplier'
                ])->get(),

            'total_transaksi' =>
                TransaksiMasuk::count(),

            'total_barang_masuk' =>
                TransaksiMasuk::sum('jumlah'),

            'total_supplier' =>
                Supplier::count()
        ]);
    }

    public function keluar()
    {
        return view('laporan.keluar', [
            'transaksi' => TransaksiKeluar::with('barang')->get(),

            'total_transaksi' =>
                TransaksiKeluar::count(),

            'total_barang_keluar' =>
                TransaksiKeluar::sum('jumlah'),

            'total_tujuan' =>
                TransaksiKeluar::distinct('tujuan')->count('tujuan')
        ]);
    }


    // Export Import
    public function exportPdf()
    {
        $barang = Barang::all();

        $pdf = Pdf::loadView(
            'laporan.stok_pdf',
            compact('barang')
        );

        return $pdf->download('laporan_stok.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(
            new StokExport(),
            'laporan_stok.xlsx'
        );
    }

    public function cetakPdf()
    {
        $barang = Barang::all();

        $pdf = Pdf::loadView(
            'laporan.stok_pdf',
            compact('barang')
        );

        return $pdf->stream('laporan_stok.pdf');
    }

    public function kirimEmail()
    {
        $barang = Barang::all();

        Mail::to('luhtitisari42@gmail.com')
            ->send(
                new LaporanStokMail(
                    $barang,
                    Barang::count(),
                    Barang::sum('stok')
                )
            );

        return redirect()
            ->route('laporan.stok')
            ->with(
                'success',
                'Laporan berhasil dikirim ke email'
            );
    }
}
