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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code');
            $table->string('product_name');
            $table->string('product_description');
            $table->string('product_image');
            $table->string('product_color');
            $table->string('product_size');
            $table->integer('product_quantity');
            $table->decimal('product_price', 10, 2);
            $table->decimal('discount_price', 10, 2);
            $table->integer('uploaded_by');
            $table->string('extras');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
