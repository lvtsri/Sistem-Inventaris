@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- Card -->
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Barang</h5>
                <div class="clearfix"></div>
                <h2>{{ $total_barang }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Supplier</h5>
                <div class="clearfix"></div>
                <h2>{{ $total_supplier }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Barang Masuk</h5>
                <div class="clearfix"></div>
                <h2>{{ $total_transaksi_masuk }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Barang Keluar</h5>
                <div class="clearfix"></div>
                <h2>{{ $total_transaksi_keluar }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Tabel -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">

            <div class="card-header">
                <h5>Barang Terbaru</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered text-center">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Stok</th>
                            <th>Harga</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($barang_terbaru as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $b->kode_barang }}</td>
                            <td>{{ $b->nama_barang }}</td>
                            <td>{{ $b->stok }}</td>
                            <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

@endsection