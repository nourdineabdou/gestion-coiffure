<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model

{
    protected $fillable = ['total', 'mode_paiement', 'subscription_id', 'status'];

    public function products() {
    return $this->belongsToMany(Product::class)->withPivot('quantite','prix');
}

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }
}
