<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi melalui mass assignment.
     * * @var array
     */
    protected $fillable = [
        'product_id',
        'image'
    ];

    /**
     * Relasi: Setiap gambar tambahan ini dimiliki oleh satu produk.
     * Inverse dari relasi hasMany yang ada di Model Product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}