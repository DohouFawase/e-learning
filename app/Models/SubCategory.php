<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    // protected $guarded = ['category_id', 'slug', 'name'];
    protected $fillable = ['category_id', 'slug', 'name'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
