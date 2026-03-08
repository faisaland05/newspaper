<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    protected $table = 'carts';
    public function cart_items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
}
