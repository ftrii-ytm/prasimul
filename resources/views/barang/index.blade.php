@extends('layout')

@section('content')
<div class="container">
    <h3 class="mb-3">Data Barang</h3>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('barang.create') }}" class="btn btn-primary mb-3">
        + Tambah Barang
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Harga Jual</th>
                <th>Harga Beli</th>
                <th>Satuan</th>
                <th>Kategori</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barang as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ number_format($item->harga_jual) }}</td>
                    <td>{{ number_format($item->harga_beli) }}</td>
                    <td>{{ $item->satuan }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>
                        <a href="{{ route('barang.edit', $item->kode_barang) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('barang.destroy', $item->kode_barang) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Data barang belum ada
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
