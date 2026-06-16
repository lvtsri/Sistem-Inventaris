@extends('layouts.app')

@section('title', 'Laporan Barang Masuk')

@section('content')

<!-- CARD -->
<div class="row">

    <div class="col-md-4 mb-3">

        <div class="card text-white bg-primary">

            <div class="card-body">

                <h5 class="card-title">
                    Total Transaksi
                </h5>

                <div class="clearfix"></div>

                <h2>
                    {{ $total_transaksi }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-3">

        <div class="card text-white bg-success">

            <div class="card-body">

                <h5 class="card-title">
                    Total Barang Masuk
                </h5>

                <div class="clearfix"></div>

                <h2>
                    {{ $total_barang_masuk }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-3">

        <div class="card text-white bg-info">

            <div class="card-body">

                <h5 class="card-title">
                    Total Supplier
                </h5>

                <div class="clearfix"></div>

                <h2>
                    {{ $total_supplier }}
                </h2>

            </div>

        </div>

    </div>

</div>

<!-- TABEL -->

<div class="row mt-4">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">

                <h5>
                    Data Barang Masuk
                </h5>

            </div>

            <div class="card-body">

                <table
                    id="laporanMasukTable"
                    class="table table-bordered table-striped text-center">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Tanggal</th>

                            <th>Kode Barang</th>

                            <th>Nama Barang</th>

                            <th>Supplier</th>

                            <th>Jumlah</th>

                            <th>Harga Beli</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transaksi as $t)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $t->tanggal_masuk }}
                            </td>

                            <td>
                                {{ $t->barang->kode_barang }}
                            </td>

                            <td>
                                {{ $t->barang->nama_barang }}
                            </td>

                            <td>
                                {{ $t->supplier->nama_supplier }}
                            </td>

                            <td>
                                {{ $t->jumlah }}
                            </td>

                            <td>
                                Rp {{ number_format($t->harga_beli, 0, ',', '.') }}
                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="7">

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

@push('scripts')
<script>
    $(document).ready(function () {
        $('#laporanMasukTable').DataTable();
    });
</script>
@endpush