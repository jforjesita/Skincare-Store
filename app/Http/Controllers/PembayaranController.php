<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    // tampil data pembayaran
    public function index()
    {
        $pembayaran = DB::table('pembayaran')->get();
        return view('pembayaran.index', compact('pembayaran'));
    }

    // FORM tambah pembayaran
    public function create()
    {
        return view('pembayaran.create');
    }

    // SIMPAN pembayaran
    public function store(Request $request)
    {
        DB::table('pembayaran')->insert([
            'id_transaksi' => $request->id_transaksi,
            'metode_bayar' => $request->metode_bayar,
            'status'       => $request->status,
        ]);

        return redirect()->route('pembayaran.index')
                         ->with('success', 'Pembayaran berhasil disimpan');
    }
}
