<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
    // Mengambil data produk untuk ditampilkan langsung di dashboard user
    $products = \App\Models\Product::with('category')->latest()->get();
    
    return view('user.dashboard', compact('products'));
    }   
}