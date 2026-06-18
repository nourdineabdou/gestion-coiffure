<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'client_nom',
        'client_telephone',
        'date',
        'heure',
        'statut',
        'remise',
        'statut_paiement',
        'mode_paiement',
        'sale_id',
        'note',
    ];

    protected $casts = [
        'date'   => 'date',
        'remise' => 'decimal:2',
    ];

    public function services()
    {
        return $this->belongsToMany(Service::class);
    }

    /** Total des services avant remise */
    public function totalBrut(): float
    {
        return (float) $this->services->sum('prix');
    }

    /** Total après remise */
    public function totalNet(): float
    {
        return max(0, $this->totalBrut() - (float) $this->remise);
    }

    /** Vrai si l'heure du RDV est dépassée et le client pas encore payé */
    public function isOverdue(): bool
    {
        if ($this->statut_paiement === 'paye') return false;
        $rdv = \Carbon\Carbon::parse($this->date->toDateString() . ' ' . $this->heure);
        return $rdv->isPast();
    }

    /** Vrai si le RDV est dans moins d'1 heure */
    public function isSoon(): bool
    {
        if ($this->statut_paiement === 'paye') return false;
        $rdv = \Carbon\Carbon::parse($this->date->toDateString() . ' ' . $this->heure);
        return $rdv->isFuture() && $rdv->diffInMinutes(now()) <= 60;
    }
}

