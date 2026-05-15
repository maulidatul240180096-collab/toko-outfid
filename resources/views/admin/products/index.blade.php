<!DOCTYPE html>
<html>
<head>

    <title>Admin Produk</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

</head>
<body>

<nav class="admin-navbar">

    <h2>DailyOutfid</h2>

    <div>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/produk">Toko</a>
    </div>

</nav>

<div style="padding:20px;">

<h1>Kelola Produk</h1>

<a href="/admin/products/create">
    <button class="btn">+ Tambah Produk</button>
</a>

</div>

<div class="produk-grid">

@foreach($products as $p)

<div class="produk-card">

    <img src="{{ asset($p->gambar) }}">

    <h3>{{ $p->nama_produk }}</h3>

    <p>Rp {{ number_format($p->harga) }}</p>

    <p>Stok: {{ $p->stok }}</p>

    <p>Kategori: {{ $p->kategori }}</p>

    <div class="admin-actions">

        <a href="/admin/products/edit/{{ $p->id }}">
            <button class="btn">Edit</button>
        </a>

        <a href="/admin/products/delete/{{ $p->id }}">
            <button class="btn">Hapus</button>
        </a>

    </div>

</div>

@endforeach

</div>

</body>
</html>