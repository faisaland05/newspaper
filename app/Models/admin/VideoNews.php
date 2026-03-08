<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;

class VideoNews extends Model
{
    protected $table = 'video_newses';
    protected $fillable = ['news_date', 'news_type', 'category', 'division', 'district', 'title', 'sub_title','video_link','file_name', 'view_count','is_featured', 'is_active','created_by', 'updated_by'];
}
