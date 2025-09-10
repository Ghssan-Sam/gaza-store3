<?php

namespace App\Models;

use App\Traits\Trans;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory,Trans;
    protected $guarded =[ ];

    function product(){
        return $this->hasMany(Product::class);
    }

    function image(){
        return $this->morphOne(Image::class, 'imageable');
    }
    function getImgPathAttribute(){
        $url = 'https://via.placeholder.com/100x60';

        if($this->image){
            $url=asset('images/'.$this->image->path);
        }
        return $url;

    }
}
