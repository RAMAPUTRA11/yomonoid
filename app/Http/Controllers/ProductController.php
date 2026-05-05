<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // --- AREA USER ---

    /**
     * Menampilkan katalog produk untuk User (Shop Page)
     */
    public function userIndex()
    {
        $products = Product::latest()->get();
        return view('user.shop', compact('products'));
    }

    /**
     * Menampilkan detail produk berdasarkan slug
     */
    public function show($slug)
    {
        // Warnanya udah di-handle casting array di Model, jadi gak perlu ->with('colors')
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('user.product-detail', compact('product'));
    }


    // --- AREA ADMIN (INVENTORY) ---

    /**
     * Daftar produk di dashboard Admin
     */
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Khusus admin bos!');
        }

        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Form tambah produk
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category_id' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload Gambar
        $imageName = time() . '.' . $request->image->extension();
        $request->image->storeAs('public/products', $imageName);

        Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'image' => $imageName,
            'colors' => $request->colors, // Kirim array warna dari form
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Archive baru berhasil ditambah!');
    }

    /**
     * Form edit produk
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update data produk
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        $data = $request->all();

        // Update Slug kalau nama berubah
        $data['slug'] = Str::slug($request->name);

        // Update Gambar kalau ada file baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            Storage::delete('public/products/' . $product->image);
            
            // Upload baru
            $imageName = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/products', $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Data berhasil di-update!');
    }

    /**
     * Hapus produk
     */
    public function destroy(Product $product)
    {
        // Hapus file gambar dari storage
        if ($product->image) {
            Storage::delete('public/products/' . $product->image);
        }

        $product->delete();
        return back()->with('success', 'Dihapus bos!');
    }
}