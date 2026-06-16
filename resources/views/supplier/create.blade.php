@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')

<a
    href="{{ route('supplier.index') }}"
    class="btn btn-outline-primary">

    ← Kembali

</a>

<div class="row justify-content-center">

    <div class="col-md-12 mt-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <form
                    action="{{ route('supplier.store') }}"
                    method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Supplier
                        </label>

                        <input
                            type="text"
                            name="nama_supplier"
                            class="form-control"
                            value="{{ old('nama_supplier') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Kontak
                        </label>

                        <input
                            type="text"
                            name="kontak"
                            class="form-control"
                            value="{{ old('kontak') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            class="form-control"
                            rows="4">{{ old('alamat') }}</textarea>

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