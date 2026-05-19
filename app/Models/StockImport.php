<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockImport extends Model
{
    protected $fillable = [
        'ingredient_id',
        'quantity',
        'total_price'
    ];

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }
}
