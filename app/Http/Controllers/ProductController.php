<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function dashboard() {
        // Ambil data terbaru dari database
        $products = Product::latest()->get(); 
        return view('products.dashboard', compact('products'));
    }

    public function create() {
        return view('products.create');
    }

    public function store(Request $request) {
        // Hapus titik jika user menginput harga pakai format rupiah (misal: 20.000 jadi 20000)
        $cleanPrice = str_replace('.', '', $request->price);

        Product::create([
            'name' => $request->name,
            'price' => $cleanPrice,
            'description' => $request->description,
        ]);

        return redirect('/dashboard')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id) {
        $product = Product::find($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id) {
        // Hapus titik juga saat update
        $cleanPrice = str_replace('.', '', $request->price);

        Product::where('id', $id)->update([
            'name' => $request->name,
            'price' => $cleanPrice,
            'description' => $request->description,
        ]);

        return redirect('/dashboard')->with('success', 'Produk berhasil diperbarui!');
    }

    public function delete($id) {
        Product::where('id', $id)->delete();
        return redirect('/dashboard')->with('success', 'Produk berhasil dihapus!');
    }
}