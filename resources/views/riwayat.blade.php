<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
</head>
<body>

    <nav class="navbar">

    <h2>DailySlay Outfid💕</h2>

    <div>
        <a href="/dashboard">Dashboard</a>

        <a href="/produk">Produk</a>

     <a href="/keranjang" class="cart-icon">
    🛒
    <span id="cart-count">{{ $cartCount ?? 0 }}</span>
</a>
    </div>

</nav>

<h1>Riwayat Pesanan</h1>

<div class="riwayat-container">

@if(count($pesanan) == 0)
    <p>Belum ada pesanan</p>
@else

@foreach($pesanan as $order)

<div class="order-card">

    <div class="order-header">
        <h3>{{ $order->nama }}</h3>
        <span class="status">{{ $order->status }}</span>
    </div>

    <p>{{ $order->alamat }}</p>

    <p><b>No HP:</b> {{ $order->no_hp }}</p>

<p><b>Pembayaran:</b> COD</p>

    <hr>
@foreach($order->items as $item)

<div class="order-item">

    <img src="{{ asset($item->gambar) }}" width="100">

    <h4>{{ $item->nama_produk }}</h4>

    <p>Jumlah: {{ $item->qty }}</p>

</div>

@endforeach

    <div class="order-total">
        Total: Rp {{ number_format($order->total) }}
    </div>

    @if($order->status == 'Selesai')

<form method="GET" action="/riwayat/hapus/{{ $order->id }}">

    <button class="btn-delete">
        Selesai
    </button>

</form>

@endif
</div>

@endforeach

@endif

</div>

<br>
</body>
</html>