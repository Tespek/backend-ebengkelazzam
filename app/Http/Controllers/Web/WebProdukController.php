<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\produk;
use App\Models\kategori_produk;
use App\Models\setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebProdukController extends Controller
{
    public function index(Request $request)
    {
        $bengkel = setting::first();

        $query = produk::with('kategori')->latest();

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $produks    = $query->paginate(15)->withQueryString();
        $kategoris  = kategori_produk::orderBy('nama_kategori')->get();

        $stats = [
            'total'        => produk::count(),
            'stok_habis'   => produk::where('stok', 0)->count(),
            'stok_rendah'  => produk::where('stok', '>', 0)->where('stok', '<=', 5)->count(),
        ];

        return view('produk.index', compact('bengkel', 'produks', 'kategoris', 'stats'));
    }

    public function create()
    {
        $bengkel   = setting::first();
        $kategoris = kategori_produk::orderBy('nama_kategori')->get();

        return view('produk.create', compact('bengkel', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_produks,id',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'berat'       => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produks', 'public');
        }

        produk::create($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $bengkel   = setting::first();
        $produk    = produk::findOrFail($id);
        $kategoris = kategori_produk::orderBy('nama_kategori')->get();

        return view('produk.edit', compact('bengkel', 'produk', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $produk = produk::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_produks,id',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'berat'       => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produks', 'public');
        }

        $produk->update($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = produk::findOrFail($id);

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
