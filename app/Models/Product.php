<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\StatusEnum;
use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Tag;

class Product extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'price',
        'status',
    ];

    protected $casts = [
        'status'=>StatusEnum::class
    ];

    function Category():BelongsTo {
        return $this->belongsTo(Category::class);
    }

    function Tags(){
        return $this->belongsToMany(Tag::class);
    }
}
