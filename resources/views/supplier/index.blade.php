@extends('layouts.app')

@section('title', 'Supplier')

@section('content')

<div class="d-flex justify-content-end">
    <a href="{{ route('supplier.create') }}" class="btn btn-primary"> + Tambah Supplier </a>
</div>

<div class="card mt-4">

    <div class="card-body">
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse($supplier as $s)

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->nama_supplier }}</td>
                <td>{{ $s->kontak }}</td>
                <td>{{ $s->email }}</td>
                <td>{{ $s->alamat }}</td>
                <td>
                    <a href="{{ route('supplier.edit', $s->id_supplier) }}" class="btn btn-primary">
                    Edit
                    </a>
                    <form class="d-inline" action="{{ route('supplier.destroy', $s->id_supplier) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Hapus supplier?')" class="btn btn-danger">
                        Hapus
                        </button>
                    </form>
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="6">Belum ada data</td>
            </tr>

            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection