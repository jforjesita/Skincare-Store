<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = DB::table('pelanggan')->get();
        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        DB::table('pelanggan')->insert([
            'nama'   => $request->nama,
            'alamat' => $request->alamat,
            'no_hp'  => $request->no_hp
        ]);

        return redirect('/pelanggan');
    }

    public function edit($id)
    {
        $pelanggan = DB::table('pelanggan')->where('id_pelanggan', $id)->first();
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        DB::table('pelanggan')->where('id_pelanggan', $id)->update([
            'nama'   => $request->nama,
            'alamat' => $request->alamat,
            'no_hp'  => $request->no_hp
        ]);

        return redirect('/pelanggan');
    }

    public function destroy($id)
    {
        DB::table('pelanggan')->where('id_pelanggan', $id)->delete();
        return redirect('/pelanggan');
    }
}
