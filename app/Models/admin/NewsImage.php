<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;

class NewsImage extends Model
{
    protected $table = 'news_images';
    protected $fillable = ['news_id', 'file_name', 'file_path', 'alt_text', 'caption', 'sort_order', 'is_primary', 'is_active', 'created_by', 'updated_by', 'created_at', 'updated_at', 'deleted_at'];
    
    public function news()
    {
        return $this->belongsTo(News::class, 'news_id', 'id');
    }
}
