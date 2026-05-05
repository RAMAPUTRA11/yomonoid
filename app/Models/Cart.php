<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'product_id', 
        'color', 
        'size', 
        'quantity'
    ];

    /**
     * Relasi ke User (Satu baris keranjang milik satu user)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Product (Kita perlu ambil info nama/harga produk di halaman Cart)
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}