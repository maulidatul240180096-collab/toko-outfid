<!DOCTYPE html>
<html>
<head>
    <title>Admin Produk</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<nav class="navbar">

    <nav class="navbar">

    <h2>Admin Panel</h2>

    <div>
        <a href="/dashboard">Dashboard</a>
        
        <a href="/admin/produk">Produk</a>

        <a href="/produk">Lihat Toko</a>

        <a href="/logout">Logout</a>
    </div>

</nav>

<h1>Tambah Produk</h1>

<form action="/admin/produk/tambah" method="POST">
    @csrf

    <input type="text" name="nama" placeholder="Nama Produk">
    <br><br>

    <input type="number" name="harga" placeholder="Harga">
    <br><br>

    <textarea name="deskripsi" placeholder="Deskripsi"></textarea>
    <br><br>

    <input type="text" name="kategori" placeholder="Kategori">
    <br><br>

    <input type="text" name="gambar" placeholder="gambar.jpg">
    <br><br>

    <button type="submit">Tambah Produk</button>
</form>

<hr>

<h2>Daftar Produk</h2>

@foreach($produk as $item)
   <div class="card">

       <img src="{{ asset($item->gambar) }}" width="120">

        <h3>{{ $item->nama }}</h3>

        <p>Harga: Rp {{ number_format($item->harga) }}</p>

        <p>Kategori: {{ $item->kategori }}</p>

        <p>{{ $item->deskripsi }}</p>

        <a href="/admin/produk/hapus/{{ $item->id }}">
    <button>Hapus</button>
</a>

<a href="/admin/produk/edit/{{ $item->id }}">
    <button>Edit</button>
</a>

    </div>
@endforeach

</body>
</html>