@extends('layout')

@section('content')
<div class="container">
    <h3 class="mb-3">Tambah Barang</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" class="form-control"
                   value="{{ old('kode_barang') }}">
        </div>

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control"
                   value="{{ old('nama_barang') }}">
        </div>

        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" class="form-control"
                   value="{{ old('harga_jual') }}">
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control"
                   value="{{ old('harga_beli') }}">
        </div>

        <div class="mb-3">
        <label>Satuan</label>
        <select name="satuan" class="form-control">
            <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>pcs</option>
            <option value="box" {{ old('satuan') == 'box' ? 'selected' : '' }}>box</option>
            <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>kg</option>
        </select>
        </div>


        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control"
                   value="{{ old('kategori') }}">
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
