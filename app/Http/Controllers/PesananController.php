<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;

class PesananController extends Controller
{
    public function simpan(Request $request)
    {
        Pesanan::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'produk' => $request->produk,
            'total' => $request->total,
            'status' => 'Diproses'
        ]);

        return redirect('/produk');
    }

    public function index()
{
    if(!session('admin')){
        return redirect('/login');
    }
    $pesanan = Pesanan::all();

    return view('admin.pesanan', compact('pesanan'));
}
}