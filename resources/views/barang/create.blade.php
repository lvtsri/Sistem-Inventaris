@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')

<a href="{{ route('barang.index') }}" class="btn btn-outline-primary">
    ← Kembali
</a>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <form
                    action="{{ route('barang.store') }}"
                    method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Kode Barang
                        </label>

                        <input
                            type="text"
                            name="kode_barang"
                            class="form-control"
                            value="{{ old('kode_barang') }}"
                            placeholder="Contoh: BRG001">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Barang
                        </label>

                        <input
                            type="text"
                            name="nama_barang"
                            class="form-control"
                            value="{{ old('nama_barang') }}"
                            placeholder="Masukkan nama barang">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Kategori
                        </label>

                        <select
                            name="id_kategori"
                            class="form-select">

                            <option selected disabled>
                                Pilih kategori
                            </option>

                            @foreach ($kategori as $k)

                                <option
                                    value="{{ $k->id_kategori }}"
                                    {{ old('id_kategori') == $k->id_kategori ? 'selected' : '' }}>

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
                                    value="{{ old('stok') }}"
                                    class="form-control">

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
                                    value="{{ old('harga') }}"
                                    class="form-control">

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
                            value="{{ old('satuan') }}"
                            class="form-control"
                            placeholder="Contoh: pcs">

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

                            Batal

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection