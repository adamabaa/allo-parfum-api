<?php
// database/migrations/xxxx_create_products_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // Nom du parfum
            $table->text('description');               // Description
            $table->decimal('price', 10, 2);           // Prix en FCFA
            $table->decimal('original_price', 10, 2)->nullable(); // Prix avant promo
            $table->string('image_url')->nullable();   // Chemin image
            $table->enum('category', ['homme', 'femme', 'mixte']);
            $table->enum('stock_status', ['available', 'limited', 'out'])
                  ->default('available');
            $table->boolean('is_featured')->default(false);  // Best seller
            $table->boolean('is_promo')->default(false);     // En promo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};