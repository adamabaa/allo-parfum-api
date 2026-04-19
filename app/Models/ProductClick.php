<?php
// app/Models/ProductClick.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductClick extends Model
{
    // Pas de created_at / updated_at classiques
    public $timestamps = false;

    protected $fillable = ['product_id', 'clicked_at'];

    // Relation inverse : un clic appartient à un produit
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}