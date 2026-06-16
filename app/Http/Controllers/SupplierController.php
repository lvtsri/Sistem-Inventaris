<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        return view('supplier.index', [
            'supplier' => Supplier::orderBy(
                'id_supplier',
                'desc'
            )->get(),

            'total_supplier' =>
                Supplier::count()
        ]);
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $validated =
            $request->validate([

                'nama_supplier' =>
                    'required',

                'kontak' =>
                    'required',

                'email' =>
                    'nullable|email',

                'alamat' =>
                    'required'
            ]);

        Supplier::create(
            $validated
        );

        return redirect()
            ->route(
                'supplier.index'
            )
            ->with(
                'success',
                'Supplier berhasil ditambahkan'
            );
    }

    public function edit(Supplier $supplier)
    {
        return view(
            'supplier.edit',
            [
                'supplier' => $supplier
            ]
        );
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required',
            'kontak' => 'nullable',
            'email' => 'nullable|email',
            'alamat' => 'nullable'
        ]);

        $supplier->update($validated);

        return redirect()
            ->route('supplier.index')
            ->with(
                'success',
                'Supplier berhasil diperbarui'
            );
    }

    public function destroy(Supplier $supplier) {

        $supplier->delete();

        return redirect()
            ->route(
                'supplier.index'
            )
            ->with(
                'success',
                'Supplier berhasil dihapus'
            );
    }
}