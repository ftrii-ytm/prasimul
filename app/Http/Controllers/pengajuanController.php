<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Barang;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    // tampilkan semua pengajuan
    public function index()
    {
        $pengajuan = Pengajuan::with('barang')->get();
        return view('pengajuan.index', compact('pengajuan'));
    }

    // form tambah pengajuan
    public function create()
    {
        $barang = Barang::all();
        return view('pengajuan.create', compact('barang'));
    }

    // simpan pengajuan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_faktur'     => 'required|unique:pengajuan,no_faktur',
            'tgl_faktur'    => 'required|date',
            'nama_konsumen' => 'required|string',
            'kode_barang'   => 'required|exists:barang,kode_barang',
            'jumlah'        => 'required|integer|min:1',
            'harga_satuan'  => 'required|string',
        ]);

        $validated['harga_total'] =
            $validated['jumlah'] * $validated['harga_satuan'];

        Pengajuan::create($validated);

        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil ditambahkan');
    }

    // form edit
    public function edit($no_faktur)
    {
        $pengajuan = Pengajuan::findOrFail($no_faktur);
        $barang = Barang::all();

        return view('pengajuan.edit', compact('pengajuan', 'barang'));
    }

    // update pengajuan
    public function update(Request $request, $no_faktur)
    {
        $pengajuan = Pengajuan::findOrFail($no_faktur);

        $validated = $request->validate([
            'tgl_faktur'    => 'required|date',
            'nama_konsumen' => 'required|string',
            'kode_barang'   => 'required|exists:barang,kode_barang',
            'jumlah'        => 'required|integer|min:1',
            'harga_satuan'  => 'required|string',
        ]);

        $validated['harga_total'] =
            $validated['jumlah'] * $validated['harga_satuan'];

        $pengajuan->update($validated);

        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil diupdate');
    }

    // hapus pengajuan
    public function destroy($no_faktur)
    {
        $pengajuan = Pengajuan::findOrFail($no_faktur);
        $pengajuan->delete();

        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil dihapus');
    }
}
