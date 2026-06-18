<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['nom', 'description', 'prix', 'stock', 'photo', 'use_for_service'];

    protected $casts = [
        'use_for_service' => 'boolean',
    ];

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }
}
