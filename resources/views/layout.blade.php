<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    @section('content')
    <h2>HOME</h2>
    
</head>
<body>

    <nav>
        <a href="{{ route('barang.index') }}">Barang</a> |
        <a href="{{ route('pengajuan.index') }}">Penjualan</a>
    </nav>

    <hr>

    @yield('content')
 
</body>
</html>
