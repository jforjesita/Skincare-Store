<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailTransaksiController extends Controller
{
    public function index()
    {
        $detail = DB::table('detail_transaksi')->get();
        return view('detail_transaksi.index', compact('detail'));
    }

    // 👉 untuk menampilkan form tambah
    public function create()
    {
        return view('detail_transaksi.create');
    }

    // 👉 untuk menyimpan data
    public function store(Request $request)
    {
        DB::table('detail_transaksi')->insert([
            'id_transaksi' => $request->id_transaksi,
            'kode_produk'  => $request->kode_produk,
            'jumlah_beli'  => $request->jumlah_beli,
        ]);

        return redirect('/detail_transaksi')
               ->with('success', 'Detail transaksi berhasil ditambahkan');
    }
}
