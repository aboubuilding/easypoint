<?php
namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;

use App\Models\Poste;
use App\Repositories\Interfaces\PosteRepositoryInterface;

class PosteRepository extends BaseRepository implements PosteRepositoryInterface
{
    public function __construct(Poste $poste)
    {
        $this->model = $poste;
    }



public function allWithEmployesCount(): Collection
{
    return Poste::withCount(['employes' => function ($query) {
        $query->where('etat', 1);
    }])
    ->where('etat', 1)
    ->get();
}
}
