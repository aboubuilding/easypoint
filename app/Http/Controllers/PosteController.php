<?php

namespace App\Http\Controllers;

use App\Services\PosteService;
use App\Http\Requests\StoreOrUpdatePosteRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class PosteController extends Controller
{
    protected PosteService $posteService;

    public function __construct(PosteService $posteService)
    {
        $this->posteService = $posteService;
    }

    /**
     * Affiche la liste des postes actifs (vers une vue Blade)
     */
    public function liste()
    {
        try {
            $postes = $this->posteService->getAll(); // retourne id, intitule, nombre_employes
            return view('poste.liste', compact('postes'));
        } catch (Exception $e) {
            Log::error('Erreur chargement postes : ' . $e->getMessage());
            return back()->withErrors('Impossible de charger la liste des postes.');
        }
    }

    /**
     * Enregistre un nouveau poste
     */
    public function store(StoreOrUpdatePosteRequest $request): JsonResponse
    {
        try {
            $poste = $this->posteService->create($request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Poste ajouté avec succès.',
                'data' => $poste,
            ]);
        } catch (Exception $e) {
            Log::error('Erreur création poste : ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de l’ajout du poste.',
            ], 500);
        }
    }

    /**
     * Récupère les données d’un poste en JSON
     */
    public function show($id): JsonResponse
    {
        try {
            $poste = $this->posteService->find($id);

            if (!$poste) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Poste non trouvé.',
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $poste,
            ]);
        } catch (Exception $e) {
            Log::error("Erreur récupération poste ID $id : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Erreur serveur lors de la récupération du poste.',
            ], 500);
        }
    }

    /**
     * Met à jour un poste existant
     */
    public function update(StoreOrUpdatePosteRequest $request, $id): JsonResponse
    {
        try {
            $this->posteService->update($id, $request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Poste mis à jour avec succès.',
            ]);
        } catch (Exception $e) {
            Log::error("Erreur mise à jour poste ID $id : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la mise à jour du poste.',
            ], 500);
        }
    }

    /**
     * Supprime un poste
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->posteService->delete($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Poste supprimé avec succès.',
            ]);
        } catch (Exception $e) {
            Log::error("Erreur suppression poste ID $id : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la suppression du poste.',
            ], 500);
        }
    }
}
