<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    // Appointment.php
    protected $fillable = ['date', 'heure', 'statut'];
    public function services() {
        return $this->belongsToMany(Service::class);
    }

}
