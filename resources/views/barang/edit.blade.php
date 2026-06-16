@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')

<a
    href="{{ route('barang.index') }}"
    class="btn btn-outline-primary">

    ← Kembali

</a>

<div class="row justify-content-center">

    <div class="col-md-12">

        <div class="card shadow-sm">

            <div class="card-body">

                <form
                    action="{{ route('barang.update', $barang->id_barang) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            Kode Barang
                        </label>

                        <input
                            type="text"
                            name="kode_barang"
                            class="form-control"
                            value="{{ old('kode_barang', $barang->kode_barang) }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Barang
                        </label>

                        <input
                            type="text"
                            name="nama_barang"
                            class="form-control"
                            value="{{ old('nama_barang', $barang->nama_barang) }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Kategori
                        </label>

                        <select
                            name="id_kategori"
                            class="form-select">

                            @foreach ($kategori as $k)

                                <option
                                    value="{{ $k->id_kategori }}"
                                    {{ old('id_kategori', $barang->id_kategori) == $k->id_kategori ? 'selected' : '' }}>

                                    {{ $k->nama_kategori }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">
                                    Stok
                                </label>

                                <input
                                    type="number"
                                    name="stok"
                                    class="form-control"
                                    value="{{ old('stok', $barang->stok) }}">

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">
                                    Harga
                                </label>

                                <input
                                    type="number"
                                    name="harga"
                                    class="form-control"
                                    value="{{ old('harga', $barang->harga) }}">

                            </div>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Satuan
                        </label>

                        <input
                            type="text"
                            name="satuan"
                            class="form-control"
                            value="{{ old('satuan', $barang->satuan) }}">

                    </div>

                    <div class="d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-primary">

                            Simpan

                        </button>

                        <button
                            type="reset"
                            class="btn btn-secondary">

                            Reset

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection