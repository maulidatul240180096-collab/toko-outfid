<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {

    if(!session('admin')){
        return redirect('/login');
    }
        $produk = Produk::all();

        return view('admin.produk', compact('produk'));
    }

    public function tambah(Request $request)
    {
        Produk::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'gambar' => $request->gambar,
        ]);

        return redirect('/admin/produk');
    }

    public function userProduk()
    {
        $produk = Produk::all();

        return view('produk', compact('produk'));
    }

    public function hapus($id)
{
    $produk = Produk::find($id);

    $produk->delete();

    return redirect('/admin/produk');
}

public function edit($id)
{
    $produk = Produk::find($id);

    return view('admin.edit', compact('produk'));
}

public function update(Request $request, $id)
{
    $produk = Produk::find($id);

    $produk->update([
        'nama' => $request->nama,
        'harga' => $request->harga,
        'deskripsi' => $request->deskripsi,
        'kategori' => $request->kategori,
        'gambar' => $request->gambar,
    ]);

    return redirect('/admin/produk');
}
}

