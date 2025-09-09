<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;  // ✅ Sahi import
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
     use SoftDeletes; 
    protected $fillable = [
    'name',
    'description',
    'price',
    'image',
    'category_id'
];
public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
