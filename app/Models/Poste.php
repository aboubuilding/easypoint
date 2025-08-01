<?php

// app/Models/Poste.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poste extends Model
{
    protected $fillable = [
        'intitule',
        'description',
        'etat',
    ];

    /**
     * Relation avec les employés
     */
    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class, 'poste_id');
    }

    /**
     * Accessor pour statut lisible
     */
    public function getStatutAttribute(): string
    {
        return $this->etat == 1 ? 'Actif' : 'Inactif';
    }
}
