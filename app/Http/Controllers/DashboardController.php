<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data produk supaya variabel $products tidak undefined
        $products = Product::latest()->get();

        // Lempar ke view dashboard
        return view('user.dashboard', compact('products'));
    }
}