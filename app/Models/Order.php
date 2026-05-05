<?php

// app/Models/Order.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $fillable = [
        'user_id', 'order_number', 'total_price', 'address', 'phone', 
        'courier', 'payment_method', 'payment_status', 'shipping_status', 'tracking_number'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}