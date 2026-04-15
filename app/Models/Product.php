<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['nom', 'description', 'prix', 'stock', 'photo'];

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }
}
