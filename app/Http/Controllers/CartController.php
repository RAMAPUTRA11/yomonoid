<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Menampilkan halaman keranjang belanja
     */
    public function index()
    {
        // Mengambil item keranjang beserta data produk terkait
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        
        // Menghitung Subtotal: (Harga Produk * Jumlah)
        $subtotal = $cartItems->sum(function($item) {
            return $item->product ? ($item->product->price * $item->quantity) : 0;
        });
        
        // Logika Ongkir: Gratis jika total belanja > 1jt, selain itu 50rb
        // Jika keranjang kosong, ongkir diset 0
        $shipping = ($subtotal > 1000000 || $subtotal == 0) ? 0 : 50000; 
        
        $total = $subtotal + $shipping;

        return view('user.cart', compact('cartItems', 'subtotal', 'shipping', 'total'));
    }

    /**
     * Menyimpan produk ke keranjang (Add to Cart)
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari form detail produk
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'color' => 'required|string' // Menangkap input radio 'color'
        ]);

        // 2. Cek apakah user sudah punya produk yang SAMA dengan WARNA yang SAMA
        $cart = Cart::where('user_id', Auth::id())
                    ->where('product_id', $request->product_id)
                    ->where('color', $request->color)
                    ->first();

        if($cart) {
            // Jika kombinasi produk & warna sudah ada, cukup tambahkan quantity
            $cart->increment('quantity');
        } else {
            // Jika belum ada, buat data baru di tabel carts
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'color' => $request->color,
                'quantity' => 1
            ]);
        }

        // 3. Redirect ke halaman keranjang dengan pesan sukses
        return redirect()->route('cart.index')->with('success', 'Item successfully added to your archive.');
    }

    /**
     * Menghapus item dari keranjang
     */
    public function destroy(Cart $cart)
    {
        // Pastikan hanya pemilik keranjang yang bisa menghapus
        if ($cart->user_id === Auth::id()) {
            $cart->delete();
            return back()->with('success', 'Item removed.');
        }
        
        return back()->with('error', 'Action unauthorized.');
    }
}