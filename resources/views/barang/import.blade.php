@extends('layouts.app')

@section('title', 'Import Barang')

@section('content')

<a href="{{ route('barang.index') }}" class="btn btn-outline-primary">
    ← Kembali
</a>

<div class="card mt-3">
    <div class="card-header">
        <h5>Import Data Barang</h5>
    </div>

    <div class="card-body">

        <form
            action="{{ route('barang.import.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Pilih File Excel</label>

                <input
                    type="file"
                    name="file"
                    class="form-control">
            </div>

            <button
                type="submit"
                class="btn btn-success">

                Import

            </button>

        </form>

    </div>

</div>

@endsection