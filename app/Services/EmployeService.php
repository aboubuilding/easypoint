<?php



namespace App\Services;

use App\Repositories\Interfaces\EmployeRepositoryInterface;
use App\Models\Employe;
use Illuminate\Support\Collection;
use Exception;

class EmployeService
{
    protected EmployeRepositoryInterface $employeRepository;

    public function __construct(EmployeRepositoryInterface $employeRepository)
    {
        $this->employeRepository = $employeRepository;
    }

    public function getAllDetails(): \Illuminate\Support\Collection
{
    return $this->employeRepository->allActifsWithLastPresence()->map(function ($employe) {
        return [
            'id'             => $employe->id,
            'nom_complet'    => $employe->nom_complet,
            'poste'          => optional($employe->poste)->intitule,
            'date_presence'  => optional($employe->dernierePresence)->date_presence,
            'heure_arrivee'  => optional($employe->dernierePresence)->heure_arrivee,
        ];
    });
}

    public function find(int $id): ?Employe
    {
        return $this->employeRepository->findById($id);
    }

    public function create(array $data): Employe
    {
        return $this->employeRepository->create($data);
    }

    public function update(int $id, array $data): Employe
    {
        $employe = $this->find($id);

        if (!$employe) {
            throw new Exception("Employé non trouvé.");
        }

        return $this->employeRepository->update($employe->id, $data);
    }

    public function delete(int $id): bool
    {
        $employe = $this->find($id);

        if (!$employe) {
            throw new Exception("Employé non trouvé.");
        }

        return $this->employeRepository->delete($id);
    }
}
