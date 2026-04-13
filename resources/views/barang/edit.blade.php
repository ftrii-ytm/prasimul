@extends('layout')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit Barang</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barang.update', $barang->kode_barang) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Kode Barang</label>
            <input type="text" class="form-control"
                   value="{{ $barang->kode_barang }}" disabled>
        </div>

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control"
                   value="{{ old('nama_barang', $barang->nama_barang) }}">
        </div>

        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" class="form-control"
                   value="{{ old('harga_jual', $barang->harga_jual) }}">
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control"
                   value="{{ old('harga_beli', $barang->harga_beli) }}">
        </div>

        <div class="mb-3">
            <label>Satuan</label>
            <input type="text" name="satuan" class="form-control"
                   value="{{ old('satuan', $barang->satuan) }}">
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control"
                   value="{{ old('kategori', $barang->kategori) }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
