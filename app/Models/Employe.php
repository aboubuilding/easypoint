<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employe extends Model
{
    protected $fillable = [
        'nom_complet',
        'email',
        'telephone',
        'poste_id',
        'etat',
    ];

    // Relation vers le poste
    public function poste(): BelongsTo
    {
        return $this->belongsTo(Poste::class, 'poste_id');
    }


    public function presences()
{
    return $this->hasMany(Presence::class);
}

public function dernierePresence()
{
    return $this->hasOne(Presence::class)->latestOfMany('date_presence');
}

    // Accessor pour savoir si l’employé est actif
    public function getStatutAttribute(): string
    {
        return $this->etat == 1 ? 'Actif' : 'Inactif';
    }
}
