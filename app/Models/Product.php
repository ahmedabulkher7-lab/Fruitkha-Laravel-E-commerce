<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'category_id',
        'image_url',
    ];
    protected $table = 'products';

             public function carts(){
            return $this->hasMany
            (Cart::class);
        }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
