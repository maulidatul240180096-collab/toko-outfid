<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\View; 

View::composer('*', function ($view) {

    $cart = session('cart', []);
    $cartCount = 0;

    foreach ($cart as $item) {
        $cartCount += $item['qty'];
    }

    $view->with('cartCount', $cartCount);
});

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/produk', function () {

    $produk = DB::table('products')
        ->where('stok', '>', 0)
        ->get();

    $cart = session('cart', []);
    $cartCount = 0;

    foreach ($cart as $item) {
        $cartCount += $item['qty'];
    }

    return view('produk', compact('produk', 'cartCount'));
});

Route::post('/cart/add/{id}', function ($id) {

    $produk = \App\Models\Product::find($id);

    $cart = session()->get('cart', []);

    if(isset($cart[$id])) {

        $cart[$id]['qty']++;

    } else {

        $cart[$id] = [
            "nama" => $produk->nama_produk,
            "harga" => $produk->harga,
            "gambar" => $produk->gambar,
            "qty" => 1
        ];
    }

    session()->put('cart', $cart);

    return response()->json($cart);
});

Route::get('/clear-cart', function () {

    session()->forget('cart');

    return 'cart cleared';
});

Route::get('/keranjang', function () {
    $cart = session('cart', []);
    $total = 0;

    foreach ($cart as $item) {
        $total += $item['harga'] * $item['qty'];
    }

    return view('keranjang', compact('cart', 'total'));
});

Route::post('/cart/add', function (Request $request) {
    $cart = session()->get('cart', []);
    $id = $request->id;

    if (isset($cart[$id])) {
        $cart[$id]['qty']++;
    } else {
        $cart[$id] = [
            'id' => $id,
            'nama' => $request->nama,
            'harga' => $request->harga,
            'gambar' => $request->gambar,
            'qty' => 1
        ];
    }

    session(['cart' => $cart]);

    return response()->json($cart);
});

Route::post('/checkout', function (Request $request) {

    $cart = session('cart', []);

    if (count($cart) == 0) {
        return redirect('/keranjang')
            ->with('error', 'Keranjang kosong');
    }

    $total = 0;

    foreach ($cart as $item) {
        $total += $item['harga'] * $item['qty'];
    }

   $orderId = DB::table('orders')->insertGetId([
    'nama' => $request->nama,
    'alamat' => $request->alamat,
    'no_hp' => $request->no_hp,
    'total' => $total,
    'status' => 'Diproses',
    'hidden_user' => 0,
    'created_at' => now(),
    'updated_at' => now()
]);

    foreach ($cart as $item) {

        DB::table('order_items')->insert([
            'order_id' => $orderId,
            'nama_produk' => $item['nama'],
            'harga' => $item['harga'],
            'qty' => $item['qty'],
            'gambar' => $item['gambar'],
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('products')
            ->where('nama_produk', $item['nama'])
            ->decrement('stok', $item['qty']);
    }

    session()->forget('cart');

    return redirect('/produk')
        ->with('success', 'Pesanan berhasil!');
});

Route::get('/checkout', function () {

    $cart = session('cart', []);

    $total = 0;

    foreach ($cart as $item) {
        $total += $item['harga'] * $item['qty'];
    }

    return view('checkout', compact('cart', 'total'));
});

Route::get('/cart/tambah/{id}', function ($id) {
    $cart = session('cart', []);

    if (isset($cart[$id])) {
        $cart[$id]['qty']++;
    }

    session(['cart' => $cart]);

    return back();
});

Route::get('/cart/kurang/{id}', function ($id) {
    $cart = session('cart', []);

    if (isset($cart[$id])) {
        $cart[$id]['qty']--;

        if ($cart[$id]['qty'] <= 0) {
            unset($cart[$id]);
        }
    }

    session(['cart' => $cart]);

    return back();
});

Route::get('/riwayat', function () {

    $pesanan = DB::table('orders')
        ->where('hidden_user', 0)
        ->orderBy('id', 'desc')
        ->get();

    foreach ($pesanan as $item) {
        $item->items = DB::table('order_items')
            ->where('order_id', $item->id)
            ->get();
    }

    return view('riwayat', compact('pesanan'));
});

Route::middleware(['auth', 'admin'])->group(function () {

   Route::get('/admin/dashboard', function () {

    $totalOrder = DB::table('orders')->count();

    $totalPendapatan = DB::table('orders')
        ->where('status', 'Selesai')
        ->sum('total');

    $orderTerbaru = DB::table('orders')
        ->orderBy('id', 'desc')
        ->limit(5)
        ->get();

    return view('admin.dashboard', compact(
        'totalOrder',
        'totalPendapatan',
        'orderTerbaru'
    ));
});

    Route::get('/admin/products', function () {
        $products = DB::table('products')->get();
        return view('admin.products.index', compact('products'));
    });

    Route::get('/admin/products/create', function () {
        return view('admin.products.create');
    });

    Route::post('/admin/products/store', function (Request $request) {
        DB::table('products')->insert([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'gambar' => $request->gambar,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/admin/products');
    });

    Route::get('/admin/products/edit/{id}', function ($id) {
        $product = DB::table('products')->where('id', $id)->first();
        return view('admin.products.edit', compact('product'));
    });

    Route::post('/admin/products/update/{id}', function ($id, Request $request) {
        DB::table('products')
            ->where('id', $id)
            ->update([
                'nama_produk' => $request->nama_produk,
                'harga' => $request->harga,
                'stok' => $request->stok,
                'kategori' => $request->kategori,
                'deskripsi' => $request->deskripsi,
                'gambar' => $request->gambar,
                'updated_at' => now()
            ]);

        return redirect('/admin/products');
    });

    Route::get('/admin/products/delete/{id}', function ($id) {
        DB::table('products')->where('id', $id)->delete();
        return back();
    });
});

Route::get('/riwayat/hapus/{id}', function ($id) {

    DB::table('orders')
        ->where('id', $id)
        ->update([
            'hidden_user' => 1
        ]);

    return back();
});

Route::get('/cart/hapus/{id}', function($id) {

    $cart = session('cart', []);

    if(isset($cart[$id])) {
        unset($cart[$id]);
    }

    session(['cart' => $cart]);

    return back();
});

Route::get('/admin/order', function () {

    $orders = DB::table('orders')
        ->orderBy('id', 'desc')
        ->get();

    return view('admin.order', compact('orders'));
});

Route::get('/admin/order/{id}', function ($id) {

    $order = DB::table('orders')
        ->where('id', $id)
        ->first();

    $items = DB::table('order_items')
        ->where('order_id', $id)
        ->get();

    return view('admin.order_detail', compact('order', 'items'));
});

Route::post('/admin/order/{id}/status', function ($id, Request $request) {

    DB::table('orders')
        ->where('id', $id)
        ->update([
            'status' => $request->status,
            'updated_at' => now()
        ]);

    return back();
});

Route::get('/admin/order/hapus/{id}', function ($id) {

    DB::table('orders')->where('id', $id)->delete();

    DB::table('order_items')->where('order_id', $id)->delete();

    return back()->with('success', 'Order dihapus');
});