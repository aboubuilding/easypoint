<?php

namespace App\Services;

use App\Repositories\Interfaces\PresenceRepositoryInterface;
use App\Imports\PresencesImport;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;


class PresenceService
{
    protected PresenceRepositoryInterface $presenceRepository;

    public function __construct(PresenceRepositoryInterface $presenceRepository)
    {
        $this->presenceRepository = $presenceRepository;
    }

    /**
     * Récupère toutes les présences
     */
    public function getAll(): Collection
    {
        return $this->presenceRepository->all();
    }

    /**
     * Importe un fichier Excel contenant les présences
     */
    public function importerDepuisFichier(UploadedFile $fichier): array
{
    $import = new \App\Imports\PresencesImport();
    $errors = $import->import($fichier);

    return $errors;
}

    /**
     * Données de reporting groupées par jour
     */
    public function reportingParJour(): Collection
    {
        return $this->presenceRepository->reportingParJour();
    }

    /**
     * Données de reporting groupées par semaine
     */
    public function reportingParSemaine(): Collection
    {
        return $this->presenceRepository->reportingParSemaine();
    }

    /**
     * Données de reporting groupées par mois
     */
    public function reportingParMois(): Collection
    {
        return $this->presenceRepository->reportingParMois();
    }
}
