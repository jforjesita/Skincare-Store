<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = DB::table('produk')->get();
        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        DB::table('produk')->insert([
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'harga'       => str_replace('.', '', $request->harga),
            'stok'        => $request->stok,
        ]);

        return redirect('/produk');
    }

    public function edit($kode)
    {
        $produk = DB::table('produk')->where('kode_produk', $kode)->first();
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $kode)
    {
        DB::table('produk')->where('kode_produk', $kode)->update([
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
        ]);

        return redirect('/produk');
    }

    public function destroy($kode)
    {
        DB::table('produk')->where('kode_produk', $kode)->delete();
        return redirect('/produk');
    }
}
