<!DOCTYPE html>
<html>
<head>
    <title>Produk</title>

   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/produk.css') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

<nav class="navbar">

    <h2>DailySlay Outfid💕</h2>

    <div>
        <a href="/dashboard">Dashboard</a>

        <a href="/produk">Produk</a>

        <a href="/riwayat">Riwayat Pesanan</a>

       <a href="/keranjang" class="cart-icon">
    🛒
    <span id="cart-count">{{ $cartCount ?? 0 }}</span>
</a>
    </div>

</nav>

<h1>Koleksi Outfid</h1>

@if(session('success'))
<script>
window.onload = function() {
    showNotif("{{ session('success') }}");
}
</script>
@endif

<div id="notifikasi"></div>

<div id="notifikasi"></div>

<input
    type="text"
    id="search"
    placeholder="Cari Style mu..."
    onkeyup="cariProduk()"
>


<button onclick="filterKategori('semua')">
    Semua
</button>

<button onclick="filterKategori('kaos')">
    Kaos
</button>

<button onclick="filterKategori('hoodie')">
    Hoodie
</button>

<button onclick="filterKategori('rok')">
    Rok
</button>

<button onclick="filterKategori('cardingan')">
    Cardigan
</button>

<button onclick="filterKategori('celana')">
    Celana
</button>

<button onclick="filterKategori('kemeja')">
    kemeja
</button>

<div id="produk-list">

@foreach($produk as $item)

<div class="card" data-kategori="{{ $item->kategori ?? 'kaos' }}">

    <div class="product-img">
        <img src="{{ asset($item->gambar) }}">
    </div>

    <div class="card-content">

        <h3>{{ $item->nama_produk }}</h3>

        <p class="harga">
            Rp {{ number_format($item->harga) }}
        </p>

        <div class="action-btn">
            <button class="btn-detail"
                onclick="toggleDetail({{ $item->id }})">
                Detail
            </button>

            <button class="btn-tambah"
                onclick="tambah({{ $item->id }})">
                Tambah
            </button>
        </div>

        <div id="detail-{{ $item->id }}" class="detail-box hidden">
            <p>{{ $item->deskripsi }}</p>
        </div>

    </div>
</div>

@endforeach

</div>

<br>

<button onclick="window.location.href='/keranjang'">
    Lihat Keranjang
</button>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>