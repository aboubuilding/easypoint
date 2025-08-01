<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportPresenceRequest;
use App\Services\PresenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class PresenceController extends Controller
{
    protected PresenceService $presenceService;

    public function __construct(PresenceService $presenceService)
    {
        $this->presenceService = $presenceService;
    }

    public function liste()
    {
        try {
            $presences = $this->presenceService->getAll();
            return view('presence.liste', compact('presences'));
        } catch (Exception $e) {
            Log::error("Erreur lors de la récupération des présences : " . $e->getMessage());
            return back()->withErrors("Erreur lors de l'affichage des présences.");
        }
    }

    public function import()
    {
        return view('presence.import');
    }

    public function valider(ImportPresenceRequest $request): JsonResponse
{
    try {
        // Lancer l'import et récupérer les erreurs éventuelles
        $import = $this->presenceService->importerDepuisFichier($request->file('fichier'));

        // Si le service retourne un tableau d'erreurs (ex: erreurs lignes Excel)
        if (is_array($import) && !empty($import)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Certaines lignes contiennent des erreurs.',
                'errors' => $import, // tableau des erreurs détaillées
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Upload réussi',
            'redirect' => route('admin_presences_liste'),
        ]);
    } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
        // Erreurs de validation dans l'import Excel
        $failures = $e->failures();

        $errors = [];
        foreach ($failures as $failure) {
            $errors[] = "Ligne {$failure->row()}: Erreur sur la colonne '{$failure->attribute()}': " . implode(', ', $failure->errors());
        }

        Log::warning("Validation Excel échouée lors de l'importation présences : " . implode(" | ", $errors));

        return response()->json([
            'status' => 'error',
            'message' => 'Erreurs de validation dans le fichier importé.',
            'errors' => $errors,
        ], 422);
    } catch (\Exception $e) {
        Log::error("Erreur lors de l'importation du fichier de présences : " . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Une erreur est survenue lors de l’importation du fichier.',
            'details' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}


    public function reporting()
    {
        try {
            return view('presence.reporting', [
                'parJour'    => $this->presenceService->reportingParJour(),
                'parSemaine' => $this->presenceService->reportingParSemaine(),
                'parMois'    => $this->presenceService->reportingParMois(),
            ]);
        } catch (Exception $e) {
            Log::error("Erreur dans le reporting : " . $e->getMessage());
            return back()->withErrors("Impossible d'afficher le reporting.");
        }
    }
}
