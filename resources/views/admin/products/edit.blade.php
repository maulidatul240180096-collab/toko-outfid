<!DOCTYPE html>
<html>
<head>

    <title>Edit Product</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
      <link rel="stylesheet" href="{{ asset('css/admin-edit.css') }}">

</head>
<body>

<div class="card">

    <h1>Edit produk</h1>

<form action="/admin/products/update/{{ $product->id }}" method="POST">

    @csrf

    <p>Nama Produk</p>
    <input type="text"
           name="nama_produk"
           value="{{ $product->nama_produk }}">

    <p>Harga</p>
    <input type="number"
           name="harga"
           value="{{ $product->harga }}">

    <p>Stok</p>
    <input type="number"
           name="stok"
           value="{{ $product->stok }}">

    <p>Kategori</p>
    <input type="text"
           name="kategori"
           value="{{ $product->kategori }}">

    <p>Deskripsi</p>
    <textarea name="deskripsi">{{ $product->deskripsi }}</textarea>

    <p>Gambar</p>
    <input type="text"
           name="gambar"
           value="{{ $product->gambar }}">

    <br><br>

    <button type="submit">
        Update Produk
    </button>
    
    <br><br>

<button type="button" onclick="window.location.href='/admin/products'">
    Kembali
</button>

</form>

</div>

</body>
</html>