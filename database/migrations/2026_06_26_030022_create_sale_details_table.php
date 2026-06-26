<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_details', function (Blueprint $table) {
            
            // 1. Primary Key
            $table->id();

            // 2. Relasi ke tabel sales
            $table->foreignId('sale_id')
                  ->constrained('sales')
                  ->cascadeOnDelete();

            // 3. Relasi ke tabel products
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->cascadeOnDelete();

            // 4. Jumlah produk yang dibeli
            $table->integer('qty');

            // 5. Harga satuan produk
            $table->decimal('price', 15, 2);

            // 6. Total harga (qty * price)
            $table->decimal('subtotal', 15, 2);

            // 7. Timestamp (created_at & updated_at)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_details');
    }
};