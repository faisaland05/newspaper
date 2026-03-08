<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;

class ArchiveNewsData extends Model
{
    protected $table = 'archive_news_data';
    protected $fillable = ['archive_news_id', 'description', 'created_by', 'updated_by'];
}
