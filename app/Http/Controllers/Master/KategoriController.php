<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        // Mengambil semua data dari tabel kategori_produks
        $kategori = KategoriProduk::all();
        return view('master.kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        // PERBAIKAN: Nama tabel di unique harus 'kategori_produks'
        $request->validate([
            'nama_kategori' => 'required|unique:kategori_produks,nama_kategori'
        ]);

        KategoriProduk::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambah!');
    }

    public function update(Request $request, $id)
    {
        // PERBAIKAN: Nama tabel di unique harus 'kategori_produks'
        $request->validate([
            'nama_kategori' => 'required|unique:kategori_produks,nama_kategori,'.$id
        ]);

        $kategori = KategoriProduk::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy($id)
    {
        KategoriProduk::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Kategori dihapus!');
    }
}
