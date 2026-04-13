@extends('layout')

@section('content')
<div class="container">
    <div class="card border-danger">
        <div class="card-header bg-danger text-white">
            Konfirmasi Hapus Barang
        </div>

        <div class="card-body">
            <p>Apakah kamu yakin ingin menghapus data berikut?</p>

            <table class="table">
                <tr>
                    <th>Kode Barang</th>
                    <td>{{ $barang->kode_barang }}</td>
                </tr>
                <tr>
                    <th>Nama Barang</th>
                    <td>{{ $barang->nama_barang }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $barang->kategori }}</td>
                </tr>
            </table>

            <form action="{{ route('barang.destroy', $barang->kode_barang) }}" method="POST">
                @csrf
                @method('DELETE')

                <button class="btn btn-danger">
                    Ya, Hapus
                </button>

                <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
