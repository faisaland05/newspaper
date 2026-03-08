<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    protected $table = 'advertisements';
    const TYPE_IMAGE = 1;
    const TYPE_VIDEO = 2;

    // added file_type so it can be mass-assigned when set by chunk upload
    protected $fillable = ['ad_section', 'ad_start', 'ad_end', 'ad_type', 'category', 'title', 'sub_title', 'file_name', 'file_type', 'ad_link', 'order', 'is_active', 'created_by', 'updated_by', 'created_at', 'updated_at']; 
    
    protected $casts = [
        'file_type' => 'integer',
    ];
}
