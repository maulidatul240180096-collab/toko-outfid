<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-create.css') }}">
</head>
<body>

<div class="admin-navbar">
    <h2>Tambah Produk</h2>
    <a href="/admin/products">Kembali</a>
</div>

<div class="form-container">

    <form method="POST" action="/admin/products/store" class="form-card">
        @csrf

        <label>Nama Produk</label>
        <input name="nama_produk" placeholder="Nama Produk">

        <label>Harga</label>
        <input name="harga" placeholder="Harga">

        <label>Stok</label>
        <input name="stok" placeholder="Stok">

        <label>Kategori</label>
        <input name="kategori" placeholder="Kategori">

        <label>Deskripsi</label>
        <textarea name="deskripsi" placeholder="Deskripsi"></textarea>

        <label>Gambar</label>
        <input name="gambar" placeholder="URL Gambar">

        <button type="submit" class="btn">Simpan</button>
    </form>

</div>

</body>
</html>