<?php
namespace App\Repositories;

use App\Models\Presence;
use App\Repositories\Interfaces\PresenceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;


class PresenceRepository extends BaseRepository implements PresenceRepositoryInterface
{
    public function __construct(Presence $presence)
    {
        $this->model = $presence;
    }

public function reportingParJour(): Collection
{
    return Presence::selectRaw('date_presence, COUNT(*) as total')
        ->groupBy('date_presence')
        ->orderBy('date_presence', 'desc')
        ->get();
}

public function reportingParSemaine(): Collection
{
    return Presence::selectRaw('YEARWEEK(date_presence, 1) as semaine, COUNT(*) as total')
        ->groupBy('semaine')
        ->orderBy('semaine', 'desc')
        ->get();
}

public function reportingParMois(): Collection
{
    return Presence::selectRaw('DATE_FORMAT(date_presence, "%Y-%m") as mois, COUNT(*) as total')
        ->groupBy('mois')
        ->orderBy('mois', 'desc')
        ->get();
}
    
}
