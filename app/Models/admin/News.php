<?php

namespace App\Models\admin;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    // use SoftDeletes;
    protected $table = 'newses';
    
    protected $fillable = ['news_date', 'news_type', 'category', 'sub_category_id', 'division', 'district', 'reporter_id', 'title', 'sub_title', 'slug', 'meta_title', 'meta_description', 'meta_keywords', 'view_count', 'like_count', 'share_count', 'banar', 'is_active', 'is_scheduled', 'scheduled_at', 'created_by', 'updated_by', 'created_at', 'updated_at', 'deleted_at'];
    
    public function newsData()
    {
        return $this->hasOne(NewsData::class, 'news_id', 'id');
    }

    public function newsImage()
    {
        return $this->hasMany(NewsImage::class, 'news_id', 'id');
    }
}
