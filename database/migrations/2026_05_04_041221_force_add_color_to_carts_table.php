<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            // Hanya tambah jika kolom BELUM ada
            if (!Schema::hasColumn('carts', 'color')) {
                $table->string('color')->after('product_id')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            // Hanya hapus jika kolom SUDAH ada
            if (Schema::hasColumn('carts', 'color')) {
                $table->dropColumn('color');
            }
        });
    }
};