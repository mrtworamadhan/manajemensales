<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan halaman katalog produk.
     */
    public function index(Request $request) // <-- TAMBAHKAN Request $request
    {
        // Ambil data produk, lalu filter jika ada input pencarian
        $products = Product::latest()
            ->when($request->input('search'), function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%')
                             ->orWhere('description', 'like', '%' . $search . '%');
            })
            ->get();

        return view('katalog', compact('products'));
    }
    public function show(Product $product)
    {
        // Laravel otomatis mengirimkan data produk yang sesuai dengan ID di URL
        return view('produk.show', compact('product'));
    }
}