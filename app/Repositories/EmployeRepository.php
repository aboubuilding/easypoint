<?php
namespace App\Repositories;

use App\Models\Employe;
use App\Repositories\Interfaces\EmployeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EmployeRepository extends BaseRepository implements EmployeRepositoryInterface
{
    public function __construct(Employe $employe)
    {
        $this->model = $employe;
    }


    public function allActifsWithLastPresence(): Collection
{
    return Employe::with(['poste', 'dernierePresence'])
        ->where('etat', 1)
        ->get();
}


    


}
