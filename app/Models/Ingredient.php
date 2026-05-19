<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
        'unit',
        'stock',
        'image',
        'type',
        'unit_price',
        'supplier_id'
    ];

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'product_ingredients'
        )->withPivot('quantity');
    }

    public function stockImports()
    {
        return $this->hasMany(StockImport::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
