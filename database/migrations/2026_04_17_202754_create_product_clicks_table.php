<?php
// database/migrations/xxxx_create_product_clicks_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                  ->constrained()        // Lié à la table products
                  ->onDelete('cascade'); // Si produit supprimé → clics supprimés aussi
            $table->timestamp('clicked_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_clicks');
    }
};