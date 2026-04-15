<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentService extends Model
{
    use HasFactory;

    // Table pivot
    protected $table = 'appointment_service';

    // Champs autorisés (optionnel si pas de colonnes supplémentaires)
    protected $fillable = [
        'appointment_id',
        'service_id',
    ];

    // Relations
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
