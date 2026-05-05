<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi
    protected $fillable = [
        'name', 
        'slug', 
        'description', 
        'price', 
        'stock', 
        'image', 
        'category_id', 
        'colors' // Kolom ini nyimpen array warna hex
    ];

    /**
     * Casting wajib: 
     * Mengubah data JSON di database menjadi array PHP secara otomatis.
     */
    protected $casts = [
        'colors' => 'array',
    ];

    /**
     * Relasi ke Category (Satu produk punya satu kategori)
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke Cart (Satu produk bisa ada di banyak keranjang)
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
}