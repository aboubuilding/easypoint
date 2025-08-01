<?php

// app/Models/Presence.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presence extends Model
{
    protected $fillable = [
        'employe_id',
        'date_presence',
        'heure_arrivee',
        'heure_depart',
        'etat',
    ];

    protected $dates = [
        'date_presence',
        'heure_arrivee',
        'heure_depart',
    ];

    /**
     * Relation vers l'employé concerné.
     */
    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'employe_id');
    }

    /**
     * Accessor : statut lisible
     */
    public function getStatutAttribute(): string
    {
        return $this->etat == 1 ? 'Actif' : 'Inactif';
    }
}
