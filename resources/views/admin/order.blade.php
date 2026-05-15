<!DOCTYPE html>
<html>
<head>
    <title>Data Order</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-navbar">
    <h2>Semua Pesanan</h2>

    <a href="/admin/dashboard">Dashboard</a>
</div>

<div class="order-detail">

@foreach($orders as $order)

<div class="order-box">

    <h3>{{ $order->nama }}</h3>

    <p>{{ $order->alamat }}</p>

    <p>Status: {{ $order->status }}</p>

    <p>Total: Rp {{ number_format($order->total) }}</p>

    <a href="/admin/order/{{ $order->id }}">
        <button class="btn">
            Detail
        </button>
    </a>

</div>

@endforeach

</div>

</body>
</html>