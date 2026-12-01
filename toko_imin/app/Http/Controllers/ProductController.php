<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // READ - daftar produk (terbaru di atas)
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    // CREATE - tampilkan form tambah
    public function create()
    {
        return view('products.create');
    }

    // CREATE - simpan data
    public function store(Request $request)
    {
        Product::create($request->only([
            'kode_produk', 'nama_produk', 'kategori', 'harga', 'stok', 'deskripsi',
        ]));

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        return redirect()->route('products.index');
    }

    // UPDATE - tampilkan form ubah
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // UPDATE - simpan perubahan
    public function update(Request $request, Product $product)
    {
        $product->update($request->only([
            'kode_produk', 'nama_produk', 'kategori', 'harga', 'stok', 'deskripsi',
        ]));

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // DELETE - hapus data
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
