<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pesanan</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <nav class="navbar">
<nav class="navbar">

    <h2>Admin Panel</h2>

    <div>
        <a href="/admin/produk">Produk</a>

        <a href="/admin/pesanan">Pesanan</a>

        <a href="/produk">Lihat Toko</a>

        <a href="/logout">Logout</a>
    </div>

</nav>

<h1>Daftar Pesanan</h1>

@foreach($pesanan as $item)

<div class="card">

    <h3>{{ $item->nama }}</h3>

    <p>Alamat: {{ $item->alamat }}</p>

    <p>Produk: {{ $item->produk }}</p>

    <p>Total: Rp {{ number_format($item->total) }}</p>

    <p>Status: {{ $item->status }}</p>

</div>

@endforeach

</body>
</html>