<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
</head>
<body>

    <nav class="navbar">
    <h2>DailySlay Outfid💕</h2>

    <div>
        <a href="/produk">Produk</a>
</a>
    </div>
</nav>

    <h1>Checkout</h1>

   <form method="POST" action="/checkout">
    @csrf

    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Alamat:</label><br>
    <textarea name="alamat" required></textarea><br><br>

    <input type="text"
       name="no_hp"
       placeholder="Nomor HP">
<br><br>

<p><b>Pembayaran:</b> COD</p>

    <h3>Daftar Pesanan</h3>

    <ul>
  @php $total = 0; @endphp

@foreach($cart as $item)
    @php
        $total += $item['harga'] * $item['qty'];
    @endphp

    <li>

        <img class="checkout-img" src="{{ asset($item['gambar']) }}">

        <div class="checkout-info">
            <div class="checkout-name">
                {{ $item['nama'] }}
            </div>

            <div class="checkout-price">
                Rp {{ number_format($item['harga']) }} x {{ $item['qty'] }}
            </div>
        </div>

    </li>
@endforeach
</ul>

   <h3>Total Belanja: Rp {{ number_format($total) }}</h3>

    <button type="submit">Pesan Sekarang</button>
</form>
    <br>

    <button onclick="window.location.href='/keranjang'">
        Kembali ke Keranjang
    </button>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>