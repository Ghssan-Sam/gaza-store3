<?php

namespace App\Models;

use App\Traits\Trans;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory,Trans;
    protected $guarded =[ ];

    function category(){
        return $this->belongsTo(Category::class)->withDefault();
    }
    function image(){
        return $this->morphOne(Image::class, 'imageable')->where('type', 'main');
    }
    function gallery(){
        return $this->morphMany(Image::class, 'imageable')->where('type', 'mgallery');
    }
    function reviews(){
        return $this->hasMany(Review::class);
    }
    function cart(){
        return $this->hasMany(Product::class);
    }
    function order_details(){
        return $this->hasMany(OrderDetail::class);
    }
}
