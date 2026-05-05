<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('order_number')->unique(); // Contoh: YMN-65231
        $table->integer('total_price');
        $table->string('address');
        $table->string('phone');
        $table->string('courier');
        $table->string('payment_method');
        // Status Pembayaran: pending, paid, cancelled
        $table->string('payment_status')->default('pending');
        // Status Pengiriman: un-processed, packing, shipping, delivered
        $table->string('shipping_status')->default('un-processed');
        $table->string('tracking_number')->nullable(); // Nomor Resi
        $table->timestamps();
    });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
