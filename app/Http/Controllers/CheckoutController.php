<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order; // Pastikan sudah buat Model Order
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Menampilkan Halaman Checkout
     */
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        // Gratis ongkir jika belanja > 1jt, selain itu 10rb
        $shipping = ($subtotal > 1000000) ? 0 : 10000;
        $total = $subtotal + $shipping;

        return view('user.checkout', compact('cartItems', 'subtotal', 'shipping', 'total'));
    }

    /**
     * Proses Simpan Order ke Database
     */
    public function process(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'address' => 'required|string',
            'phone' => 'required|string',
            'courier' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        // 2. Hitung Ulang Total (Keamanan)
        $cartItems = Cart::where('user_id', Auth::id())->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $shipping = ($subtotal > 1000000) ? 0 : 10000;
        $total = $subtotal + $shipping;

        // 3. Simpan ke Tabel Orders
        $order = Order::create([
            'user_id'        => Auth::id(),
            'order_number'   => 'YMN-' . strtoupper(Str::random(6)),
            'total_price'    => $total,
            'address'        => $request->address,
            'phone'          => $request->phone,
            'courier'        => $request->courier,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'shipping_status'=> 'un-processed',
        ]);

        // 4. Hapus Keranjang Setelah Order Berhasil Dibuat
        Cart::where('user_id', Auth::id())->delete();

        // 5. Arahkan ke Halaman Pembayaran
        return view('user.payment', [
            'order'  => $order,
            'total'  => $total,
            'method' => $request->payment_method,
            'bank'   => $request->bank_name ?? 'BNI',
            'order_id' => $order->order_number
        ]);
    }
    public function userOrders() {
    $orders = Order::where('user_id', Auth::id())->latest()->get();
    return view('user.orders', compact('orders'));
    }
    /**
     * SISI ADMIN: Menampilkan semua pesanan
     */
    public function adminIndex()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * SISI ADMIN: Update Status Pengiriman & Nomor Resi
     */
    public function adminUpdate(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'shipping_status' => $request->shipping_status,
            'payment_status'  => $request->payment_status,
            'tracking_number' => $request->tracking_number,
        ]);

        return back()->with('success', 'Order status updated successfully!');
    }
}