<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang',
            'nama_barang' => 'required',
            'harga_jual'  => 'required|integer',
            'harga_beli'  => 'required|integer',
            'satuan'      => 'required',
            'kategori'    => 'required',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan');
    }

    public function edit($kode_barang)
    {
        $barang = Barang::findOrFail($kode_barang);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $kode_barang)
    {
        $barang = Barang::findOrFail($kode_barang);

        $request->validate([
            'nama_barang' => 'required',
            'harga_jual'  => 'required|integer',
            'harga_beli'  => 'required|integer',
            'satuan'      => 'required',
            'kategori'    => 'required',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diupdate');
    }

    public function destroy($kode_barang)
    {
        $barang = Barang::findOrFail($kode_barang);
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus');
    }
}
