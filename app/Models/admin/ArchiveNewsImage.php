<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;

class ArchiveNewsImage extends Model
{
    protected $table = 'archive_news_images';
    protected $fillable = ['archive_news_id', 'file_name', 'created_by'];
}
