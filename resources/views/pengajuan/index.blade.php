@extends('layout')

@section('title', 'Data Pengajuan')

@section('content')
    <h2>Data Pengajuan</h2>

     <a href="{{ route('pengajuan.create') }}">
        + Tambah Pengajuan
    </a>

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No Faktur</th>
                <th>Tanggal</th>
                <th>Konsumen</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pengajuan as $p)
            <tr>
                <td>{{ $p->no_faktur }}</td>
                <td>{{ $p->tgl_faktur }}</td>
                <td>{{ $p->nama_konsumen }}</td>
                <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                <td>{{ $p->jumlah }}</td>
                <td>{{ $p->harga_total }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
