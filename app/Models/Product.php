<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'products';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'name',

        'price',

        'image',

        'category_id',

        'status',

        'description'

    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'price' => 'double',

    ];

    /*
    |--------------------------------------------------------------------------
    | CATEGORY
    |--------------------------------------------------------------------------
    | 1 sản phẩm thuộc 1 danh mục
    */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ORDER ITEMS
    |--------------------------------------------------------------------------
    | 1 sản phẩm có nhiều order item
    */

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // ✅ THÊM CÁI NÀY (QUAN TRỌNG)
    public function sizes()
    {
        return $this->hasMany(ProductSize::class);
    }

    /*
    |--------------------------------------------------------------------------
    | INGREDIENTS
    |--------------------------------------------------------------------------
    | Công thức nguyên liệu của sản phẩm
    */

    public function ingredients()
    {
        return $this->belongsToMany(

            Ingredient::class,

            'product_ingredients',

            'product_id',

            'ingredient_id'

        )->withPivot('quantity');
    }
}
