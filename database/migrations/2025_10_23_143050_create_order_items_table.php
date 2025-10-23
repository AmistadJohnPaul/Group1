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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to orders table
            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->onDelete('cascade');

            // Foreign key to tshirts table
            $table->foreignId('tshirt_id')
                  ->constrained('tshirts')
                  ->onDelete('cascade');

            // Quantity ordered
            $table->integer('quantity')->default(1);

            // Price at the time of order
            $table->decimal('price', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};