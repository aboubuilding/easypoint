<?php

namespace App\Http\Controllers;

use App\Services\EmployeService;
use App\Http\Requests\StoreOrUpdateEmployeRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class EmployeController extends Controller
{
    protected EmployeService $employeService;

    public function __construct(EmployeService $employeService)
    {
        $this->employeService = $employeService;
    }

    public function liste()
    {
        try {
            $employes = $this->employeService->getAllDetails();
            return view('employe.liste', compact('employes'));
        } catch (Exception $e) {
            Log::error("Erreur lors de l'affichage des employés : " . $e->getMessage());
            return back()->withErrors("Erreur de chargement des employés.");
        }
    }

  

    public function show($id): JsonResponse
{
    try {
        $employe = $this->employeService->find($id);

        if (!$employe) {
            return response()->json([
                'status' => 'error',
                'message' => 'Employé introuvable.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $employe,
        ]);
    } catch (Exception $e) {
        Log::error("Erreur lors de la récupération de l'employé ID $id : " . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Une erreur est survenue lors de la récupération de l\'employé.',
        ], 500);
    }
}

    public function store(StoreOrUpdateEmployeRequest $request): JsonResponse
    {
        try {
            $this->employeService->create($request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Employé ajouté avec succès',
                'redirect' => route('admin_employes_liste'),
            ]);
        } catch (Exception $e) {
            Log::error("Erreur ajout employé : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Une erreur est survenue lors de l’ajout de l’employé.',
            ], 500);
        }
    }

    public function update(StoreOrUpdateEmployeRequest $request, $id): JsonResponse
    {
        try {
            $this->employeService->update($id, $request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Employé mis à jour avec succès',
                'redirect' => route('admin_employes_liste'),
            ]);
        } catch (Exception $e) {
            Log::error("Erreur mise à jour employé : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Une erreur est survenue lors de la mise à jour.',
            ], 500);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $this->employeService->delete($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Employé supprimé avec succès',
            ]);
        } catch (Exception $e) {
            Log::error("Erreur suppression employé : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Impossible de supprimer cet employé.',
            ], 500);
        }
    }
}
