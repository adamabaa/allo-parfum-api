<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Les champs qu'on autorise à remplir en masse
    // POURQUOI ? Sécurité : évite qu'un utilisateur malveillant
    // envoie un champ "is_admin" par exemple
    protected $fillable = [
        'name',
        'description',
        'price',
        'original_price',
        'image_url',
        'category',
        'stock_status',
        'is_featured',
        'is_promo',
    ];

    // Laravel convertit automatiquement ces champs
    protected $casts = [
        'price'          => 'decimal:2',
        'original_price' => 'decimal:2',
        'is_featured'    => 'boolean',
        'is_promo'       => 'boolean',
    ];

    // Relation : un produit a plusieurs clics
    public function clicks()
    {
        return $this->hasMany(ProductClick::class);
    }

    // Accesseur : calcule le pourcentage de réduction
    public function getDiscountPercentAttribute(): ?int
    {
        if ($this->is_promo && $this->original_price > 0) {
            return (int) round(
                (($this->original_price - $this->price) / $this->original_price) * 100
            );
        }
        return null;
    }
}