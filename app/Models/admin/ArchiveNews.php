<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;

class ArchiveNews extends Model
{
    protected $table = 'archive_newses';
    protected $fillable = ['news_id', 'news_date', 'news_type', 'category', 'division', 'district', 'title', 'sub_title', 'view_count', 'is_featured', 'is_active','created_by', 'updated_by'];
    
    public function archive_newsData()
    {
        return $this->hasOne(ArchiveNewsData::class, 'archive_news_id', 'id');
    }

    public function archive_newsImage()
    {
        return $this->hasMany(ArchiveNewsImage::class, 'archive_news_id', 'id');
    }
}
