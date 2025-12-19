<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = DB::table('transaksi')
            ->join('pelanggan', 'transaksi.id_pelanggan', '=', 'pelanggan.id_pelanggan')
            ->select('transaksi.*', 'pelanggan.nama')
            ->get();

        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $pelanggan = DB::table('pelanggan')->get();
        return view('transaksi.create', compact('pelanggan'));
    }

    public function store(Request $request)
{
    $request->validate([
        'tgl_transaksi' => 'required|date',
        'id_pelanggan'  => 'required|exists:pelanggan,id_pelanggan',
    ]);

    DB::table('transaksi')->insert([
        'tgl_transaksi' => $request->tgl_transaksi,
        'id_pelanggan'  => $request->id_pelanggan,
    ]);

    return redirect('/transaksi')->with('success', 'Transaksi berhasil ditambahkan');
}

    public function destroy($id)
    {
        DB::table('transaksi')->where('id_transaksi', $id)->delete();
        return redirect('/transaksi');
    }
}
