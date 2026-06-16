@extends('layouts.app')

@section('title', 'Barang')

@section('content')

<!-- Card -->
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Barang</h5>
                <div class="clearfix"></div>
                <h2>{{ $total_barang }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Kategori</h5>
                <div class="clearfix"></div>
                <h2>{{ $total_kategori }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total Stok Barang</h5>
                <div class="clearfix"></div>
                <h2>{{ $total_stok }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-2 gap-4">
    <a class="btn btn-primary" href="{{ route('barang.create') }}">
        + Tambah Barang
    </a>

    <a class="btn btn-outline-success" href="{{ route('barang.import') }}">
        Import Excel
    </a>
</div>

<!-- Tabel -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <table id="barangTable" class="table table-bordered text-center datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($barang as $b)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $b->kode_barang }}</td>
                            <td>{{ $b->nama_barang }}</td>
                            <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
                            <td>{{ $b->stok }}</td>
                            <td>
                                Rp {{ number_format($b->harga, 0, ',', '.') }}
                            </td>
                            <td class="d-flex justify-content-center gap-2">

                                <a
                                    href="{{ route('barang.edit', $b->id_barang) }}"
                                    class="btn btn-primary">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('barang.destroy', $b->id_barang) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus?')">

                                        Hapus

                                    </button>

                                </form>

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
        $('#barangTable').DataTable();
    });
</script>

@endpush