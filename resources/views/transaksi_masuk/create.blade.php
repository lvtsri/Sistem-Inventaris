@extends('layouts.app')

@section('title', 'Tambah Transaksi Masuk')

@section('content')

<a
    href="{{ route('transaksi-masuk.index') }}"
    class="btn btn-outline-primary">

    ← Kembali

</a>

<div class="row justify-content-center">

    <div class="col-md-12 mt-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <form
                    action="{{ route('transaksi-masuk.store') }}"
                    method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Tanggal
                        </label>

                        <input
                            type="date"
                            name="tanggal_masuk"
                            class="form-control"
                            value="{{ old('tanggal_masuk') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Barang
                        </label>

                        <select
                            name="id_barang"
                            class="form-select">

                            <option selected disabled>

                                Pilih Barang

                            </option>

                            @foreach($barang as $b)

                            <option
                                value="{{ $b->id_barang }}"
                                {{ old('id_barang') == $b->id_barang ? 'selected' : '' }}>

                                {{ $b->kode_barang }}
                                -
                                {{ $b->nama_barang }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Supplier
                        </label>

                        <select
                            name="id_supplier"
                            class="form-select">

                            <option selected disabled>

                                Pilih Supplier

                            </option>

                            @foreach($supplier as $s)

                            <option
                                value="{{ $s->id_supplier }}"
                                {{ old('id_supplier') == $s->id_supplier ? 'selected' : '' }}>

                                {{ $s->nama_supplier }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Jumlah
                        </label>

                        <input
                            type="number"
                            name="jumlah"
                            class="form-control"
                            value="{{ old('jumlah') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Harga Beli
                        </label>

                        <input
                            type="number"
                            name="harga_beli"
                            class="form-control"
                            value="{{ old('harga_beli') }}">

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