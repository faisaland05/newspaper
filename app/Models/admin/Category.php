<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = [
        'gender_id',
        'category_id',
        'category_name',
        'slug',
        'category_image',
        'sort_order',
        'is_active'
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class);
        // return $this->hasOne(Category::class, 'categories_id');
        // return $this->hasMany(Category::class, 'categories_id');
    }
}