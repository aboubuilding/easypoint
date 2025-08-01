<?php

namespace App\Repositories;

use App\Models\Utilisateur;
use App\Repositories\Interfaces\UtilisateurRepositoryInterface;
use App\Types\TypeStatus;
use Carbon\Carbon;

class UtilisateurRepository extends BaseRepository implements UtilisateurRepositoryInterface
{

    public function __construct(Utilisateur $utilisateur)
    {
        $this->model = $utilisateur;
    }
   
    
    
    public function findByEmail(string $email): ?Utilisateur
    {
        return User::where('email', $email)->first();
    }


    
}
