@extends('layouts.app')

@section('title', 'Transaksi Keluar')

@section('content')

{{-- Card --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-danger">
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
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">
                    Barang Keluar
                </h5>
                <div class="clearfix"></div>
                <h2>
                    {{ $total_barang_keluar }}
                </h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">
                    Total Barang
                </h5>
                <div class="clearfix"></div>
                <h2>
                    {{ $total_barang }}
                </h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <h5 class="card-title">
                    Total Keluar
                </h5>
                <div class="clearfix"></div>
                <h2>
                    {{ $total_barang_keluar }}
                </h2>
            </div>
        </div>
    </div>
</div>


<div class="mb-3 text-right">
    <a
        href="#"
        class="btn btn-primary">
        + Tambah Transaksi
    </a>
</div>

{{-- Tabel --}}
<div class="card">
<div class="card-body">
    <table id="transaksiKeluarTable" class="table table-bordered datatable">
        <thead>
            <tr>
                <th>No</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Tujuan</th>
                <th>Keterangan</th>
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
                {{ $t->jumlah }}
            </td>

            <td>
                {{ $t->tanggal_keluar }}
            </td>

            <td>
                {{ $t->tujuan }}
            </td>

            <td>
                {{ $t->keterangan }}
            </td>

            <td>

                <form
                    action="{{ route('transaksi-keluar.destroy',$t->id_keluar) }}"
                    method="POST"
                    style="display:inline">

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
    $('#transaksiKeluarTable').DataTable();
});
</script>
@endpush