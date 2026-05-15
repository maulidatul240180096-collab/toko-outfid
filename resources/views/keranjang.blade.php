<!DOCTYPE html>
<html>
<head>
    <title>Keranjang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/keranjang.css') }}">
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

<h1>Keranjang Belanja</h1>

<div class="cart-container">

@if(count($cart) == 0)
    <p style="text-align:center;">Keranjang kosong</p>
@else

@foreach($cart as $id => $item)

<div class="card">

    <div class="img-box">
        <img src="{{ asset($item['gambar'] ?? 'img/default.png') }}">
    </div>

    <div class="info">
        <h3>{{ $item['nama'] }}</h3>

        <p class="price">
            Rp {{ number_format($item['harga']) }}
        </p>

        <div class="qty-box">
            <a href="/cart/kurang/{{ $id }}">-</a>
            <span>{{ $item['qty'] }}</span>
            <a href="/cart/tambah/{{ $id }}">+</a>
        </div>
        
<div class="hapus-box">
    <a href="/cart/hapus/{{ $id }}" class="btn-hapus">
        Hapus
    </a>
</div>
        <p class="subtotal">
            Subtotal: Rp {{ number_format($item['harga'] * $item['qty']) }}
        </p>
    </div>

</div>

@endforeach

<div class="cart-footer">
    <div class="total">
        Total: Rp {{ number_format($total) }}
    </div>

    <form method="GET" action="/checkout">
        <button class="btn-checkout">Checkout</button>
    </form>
</div>

@endif

</div>

<br>
</body>
</html>