<!DOCTYPE html>
<html>
<head>
    <title>Detail Order</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-navbar">
    <h2>Detail Pesanan</h2>
    <a href="/admin/dashboard">Kembali</a>
</div>

<div class="order-detail">

    <div class="order-box">

        <h3>Informasi Pesanan</h3>

        <p><b>Nama:</b> {{ $order->nama }}</p>
        
        <p><b>Alamat:</b> {{ $order->alamat }}</p>

        <p><b>No HP:</b> {{ $order->no_hp }}</p>

        <p><b>Pembayaran:</b> COD</p>

        <p>
            <b>Status:</b> 
            <span class="status">{{ $order->status }}</span>
        </p>

    </div>


    <div class="order-box">

        <h3>Produk Pesanan</h3>

        @foreach($items as $item)

        <div style="margin-bottom:20px;">

            <img src="{{ asset($item->gambar) }}"
                 width="100">

            <h4>{{ $item->nama_produk }}</h4>

            <p>Jumlah: {{ $item->qty }}</p>

            <p>
                Harga:
                Rp {{ number_format($item->harga) }}
            </p>

            <p>
                Subtotal:
                Rp {{ number_format($item->harga * $item->qty) }}
            </p>

            <hr>

        </div>

        @endforeach

    </div>

    <div class="order-box">

        <h3>Update Status</h3>

        <form method="POST" action="/admin/order/{{ $order->id }}/status">
            @csrf

            <select name="status" class="btn">
                <option value="Diproses" {{ $order->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Dikirim" {{ $order->status == 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <button type="submit" class="btn">Update</button>

        </form>

    </div>

</div>

</body>
</html>