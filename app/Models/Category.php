<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Category extends Model
{
    protected $fillable = ['name'];

    function Products(){
        return $this->hasMany(Product::class);
    }
}
