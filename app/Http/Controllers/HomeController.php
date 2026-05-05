<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // JANGAN AMBIL PRODUK DI SINI!
        // Cukup return view kosongan biar Home isinya cuma Banner.
        return view('user.home'); 
    }
}