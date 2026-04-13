@extends('layout')

@section('title', 'Tambah Pengajuan')

@section('content')
    <h2>Tambah Penjualan</h2>

    <form action="{{ route('pengajuan.store') }}" method="POST">
        @csrf

        <div>
            <label>No Faktur</label><br>
            <input type="text" name="no_faktur">
        </div><br>

        <div>
            <label>Tanggal</label><br>
            <input type="date" name="tgl_faktur">
        </div><br>

        <div>
            <label>Nama Konsumen</label><br>
            <input type="text" name="nama_konsumen">
        </div><br>

        <div>
            <label>Barang</label><br>
            <select name="kode_barang">
                @foreach ($barang as $b)
                    <option value="{{ $b->kode_barang }}">
                        {{ $b->nama_barang }}
                    </option>
                @endforeach
            </select>
        </div><br>

        <div>
            <label>Jumlah</label><br>
            <input type="number" name="jumlah">
        </div><br>

        <div>
            <label>Harga Satuan</label><br>
            <input type="number" name="harga_satuan">
        </div><br>

        <button type="submit">Simpan</button>

        <a href="{{ route('pengajuan.index') }}" class="btn btn-secondary">
            Kembali
        </a>
        
    </form>
@endsection
