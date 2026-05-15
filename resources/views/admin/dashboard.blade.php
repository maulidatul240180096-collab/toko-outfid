<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-navbar">
    <h2>Dashboard Admin</h2>

    <div>
        <a href="/admin/products">Kelola Produk</a>

        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit">
                Logout
            </button>
        </form>
    </div>
</div>

<div class="admin-grid">

    <div class="admin-card">
        <h3>Total Pesanan</h3>
        <h1>{{ $totalOrder }}</h1>
    </div>

    <div class="admin-card">
        <h3>Total Pendapatan</h3>
        <h1>Rp {{ number_format($totalPendapatan) }}</h1>
    </div>

</div>

<div class="admin-card">
    <h3>Order Terbaru</h3>

   @foreach($orderTerbaru as $order)

<div class="order-row">

    <div class="order-info">
        <a href="/admin/order/{{ $order->id }}">
            {{ $order->nama }}
        </a>

        <div class="order-price">
            Rp {{ number_format($order->total) }}
        </div>
    </div>

    @if($order->status == 'Selesai')
        <form method="GET" action="/admin/order/hapus/{{ $order->id }}">
            <button class="btn-delete-small">Hapus</button>
        </form>
    @endif

</div>

@endforeach
</div>

</body>
</html>