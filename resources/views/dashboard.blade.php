<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar">

    <div>
        <h2>DailySlay Outfid💕</h2>
        <small style="opacity:0.9;">Daily outfid, daily confidence</small>
    </div>

    <div class="nav-right">

        <a href="/produk">Produk</a>
        <a href="/keranjang">Keranjang</a>
        <a href="/riwayat">Riwayat Pesanan</a>

        <form method="POST" action="/logout" class="logout-form">
            @csrf
            <button type="submit">Logout</button>
        </form>

    </div>

</nav>

<div class="container">

    <div class="dashboard-card">

        <h1>Selamat datang di dunia style kamu💖</h1>

        <p>
            Kamu sudah masuk ke Toko Outfit.  
            Saatnya tampil cantik dengan style terbaikmu✨
        </p>

    </div>

</div>

</body>
</html>