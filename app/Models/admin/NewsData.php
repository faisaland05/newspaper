<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;

class NewsData extends Model
{
    protected $table = 'news_data';
    protected $fillable = ['news_id', 'description', 'source_name', 'source_url', 'video_url', 'audio_url', 'is_active', 'created_by', 'updated_by', 'created_at', 'updated_at', 'deleted_at'];
    public function news()
    {
        return $this->belongsTo(News::class, 'news_id', 'id');
    }
}
