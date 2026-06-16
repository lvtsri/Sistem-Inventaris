@extends('layouts.app')

@section('title', 'Transaksi Masuk')

@section('content')

<!-- CARD -->
<div class="row mb-4">

    <div class="col-md-4">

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

    <div class="col-md-4">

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

    <div class="col-md-4">

        <div class="card text-white bg-warning">

            <div class="card-body">

                <h5 class="card-title">
                    Total Pembelian
                </h5>
                <div class="clearfix"></div>
                <h2>
                    Rp {{ number_format($total_pembelian,0,',','.') }}
                </h2>

            </div>

        </div>

    </div>

</div>

<div class="mb-3 text-right">

    <a
        href="{{ route('transaksi-masuk.create') }}"
        class="btn btn-primary">

        + Tambah Transaksi

    </a>

</div>

<div class="card">

    <div class="card-body">

        <table id="transaksiMasukTable" class="table table-bordered datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Supplier</th>
                    <th>Jumlah</th>
                    <th>Harga Beli</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

                @foreach($transaksi as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        {{ $t->barang->nama_barang }}
                    </td>

                    <td>
                        {{ $t->supplier->nama_supplier }}
                    </td>

                    <td>{{ $t->jumlah }}</td>
                    <td>
                        Rp {{ number_format($t->harga_beli,0,',','.') }}
                    </td>
                    <td>
                        {{ $t->tanggal_masuk }}
                    </td>
                    <td>
                        <form
                            action="{{ route('transaksi-masuk.destroy',$t->id_masuk) }}"
                            method="POST"
                            style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function(){
    $('#transaksiMasukTable').DataTable();
});
</script>
@endpush