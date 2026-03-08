<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    protected $table = 'company';
    protected $fillable = [
        'company_logo',
        'company_name',
        'company_short_name',
        'company_slogan',
        'phone',
        'email',
        'web_url',
        'country',
        'city',
        'address',
    ];
}