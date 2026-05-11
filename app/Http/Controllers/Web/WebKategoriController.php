<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\kategori_produk;
use App\Models\setting;
use Illuminate\Http\Request;

class WebKategoriController extends Controller
{
    public function index(Request $request)
    {
        $bengkel   = setting::first();
        $kategoris = kategori_produk::withCount('produks')
            ->orderBy('nama_kategori')
            ->paginate(20);

        return view('kategori.index', compact('bengkel', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_produks,nama_kategori',
        ]);

        kategori_produk::create(['nama_kategori' => $request->nama_kategori]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kategori = kategori_produk::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_produks,nama_kategori,' . $id,
        ]);

        $kategori->update(['nama_kategori' => $request->nama_kategori]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = kategori_produk::findOrFail($id);

        if ($kategori->produks()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki produk.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
