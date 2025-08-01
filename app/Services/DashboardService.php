<?php

namespace App\Services;

use App\Models\Utilisateur;
use App\Models\Poste;
use Illuminate\Support\Collection;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardService
{
    public function getDashboardData(): Collection
{
    $today = Carbon::today();

    // Total employés actifs
    $nbEmployesActifs = \App\Models\Employe::where('etat', 1)->count();

    // Nombre d'employés présents aujourd'hui
    $nbEmployesPresents = DB::table('presences')
        ->whereDate('created_at', $today)
        ->distinct('employe_id')
        ->count('employe_id');

    return collect([
        'nb_utilisateurs' => Utilisateur::where('etat', 1)->count(),
        'nb_postes' => Poste::where('etat', 1)->count(),
        'nb_employes_actifs' => $nbEmployesActifs,
        'nb_employes_presents_aujourdhui' => $nbEmployesPresents,
    ]);
}
}
