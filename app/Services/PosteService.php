<?php

namespace App\Services;

use App\Repositories\Interfaces\PosteRepositoryInterface;
use App\Models\Poste;
use Illuminate\Support\Collection;
use Exception;

class PosteService
{
    protected PosteRepositoryInterface $posteRepository;

    public function __construct(PosteRepositoryInterface $posteRepository)
    {
        $this->posteRepository = $posteRepository;
    }

    public function getAll(): \Illuminate\Support\Collection
{
    return $this->posteRepository->allWithEmployesCount()->map(function ($poste) {
        return [
            'id'              => $poste->id,
            'intitule'        => $poste->intitule,
            'nombre_employes' => $poste->employes_count,
        ];
    });
}

    public function find(int $id): ?Poste
    {
        return $this->posteRepository->findById($id);
    }

    public function create(array $data): Poste
    {
        return $this->posteRepository->create($data);
    }

    public function update(int $id, array $data): bool
{
    $poste = $this->find($id);

    if (!$poste) {
        throw new \Exception("Poste non trouvé.");
    }

    return $this->posteRepository->update($id, $data) !== null;
}

    public function delete(int $id): bool
{
    $poste = $this->find($id);

    if (!$poste) {
        throw new \Exception("Poste non trouvé.");
    }

    return $this->posteRepository->delete($id); // On passe directement l’ID
}

}
