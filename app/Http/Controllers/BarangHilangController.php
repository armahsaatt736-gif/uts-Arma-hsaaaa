<?php

namespace App\Http\Controllers;

use App\Models\BarangHilang;
use Illuminate\Http\Request;

class BarangHilangController extends Controller
{
    public function index()
    {
        $barang = BarangHilang::all();

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        barangHilang::create([
            'nama_barang' => $request->nama_barang,
            'lokasi' => $request->lokasi,
            'status' => $request->status,
            'kontak' => $request->kontak,
        ]);

        return redirect('/barang')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = BarangHilang::findOrFail($id);

        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = BarangHilang::findOrFail($id);

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'lokasi' => $request->lokasi,
            'status' => $request->status,
            'kontak' => $request->kontak,
        ]);

        return redirect('/barang')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $barang = BarangHilang::findOrFail($id);

        $barang->delete();

        return redirect('/barang')
            ->with('success', 'Data berhasil dihapus');
    }
    public function approve($id)
{
    $barang = BarangHilang::findOrFail($id);

    $barang->update([
        'status' => 'sudah ditemukan'
    ]);

    return redirect('/barang')
        ->with('success', 'Barang berhasil ditemukan');
}
}