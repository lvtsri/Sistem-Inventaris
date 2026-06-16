@extends('layouts.app')

@section('title', 'Laporan Stok')

@section('content')

<!-- CARD -->
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">
                    Total Barang
                </h5>
                <div class="clearfix"></div>
                <h2>{{ $total_barang }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">
                    Total Stok Keseluruhan
                </h5>
                <div class="clearfix"></div>
                <h2>{{ $total_stok }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">

        <div class="card text-white bg-warning">

            <div class="card-body">

                <h5 class="card-title">
                    Nilai Inventaris
                </h5>
                <div class="clearfix"></div>
                <h2>
                    Rp {{ number_format($total_nilai, 0, ',', '.') }}
                </h2>
            </div>
        </div>
    </div>
</div>

<!-- EXPORT -->
<div class="d-flex justify-content-between mt-3">
    <div>
        <a
            href="{{ route('laporan.stok.pdf') }}"
            class="btn btn-danger">
            Export PDF
        </a>
        <a
            href="{{ route('laporan.stok.excel') }}"
            class="btn btn-success">
            Export Excel
        </a>
    </div>
    <div>
        <a
            href="{{ route('laporan.stok.cetak') }}" target="_blank"
            class="btn btn-danger">
            Cetak PDF
        </a>
        <a
            href="{{ route('laporan.stok.email') }}"
            class="btn btn-outline-danger">
            Kirim Email
        </a>
    </div>
</div>

<!-- TABEL -->

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>
                    Data Stok Barang
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Stok Terkini</th>
                    </tr>
                    </thead>
                    <tbody>

                    @forelse($barang as $b)
                    <tr>
                        <td>
                            {{ $loop->iteration }}
                        </td>
                        <td>
                            {{ $b->kode_barang }}
                        </td>
                        <td>
                            {{ $b->nama_barang }}
                        </td>
                        <td>
                            {{ $b->stok }}
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4">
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

