<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
     protected $fillable = [
        'phone',
        'name',
        'pack_id',
        'start_date',
        'end_date',
        'status',
    ];

    public function pack()
    {
        return $this->belongsTo(Pack::class);
    }

    public function sale()
    {
        return $this->hasOne(Sale::class);
    }
}
