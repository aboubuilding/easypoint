<?php

namespace App\Http\Controllers;

use App\Services\UtilisateurService;
use App\Http\Requests\StoreOrUpdateUtilisateurRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\JsonResponse;
use Exception;

class UtilisateurController extends Controller
{
    protected UtilisateurService $utilisateurService;

    public function __construct(UtilisateurService $utilisateurService)
    {
        $this->utilisateurService = $utilisateurService;
    }

    // ===== AUTHENTIFICATION =====

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function validerLogin(LoginRequest $request): JsonResponse
{
    try {
        $resultat = $this->utilisateurService->login($request->only('email', 'password'));

        if ($resultat === true) {
            return response()->json([
                'status' => 'success',
                'message' => 'Connexion réussie.',
                'redirect' => route('dashboard'),
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => $resultat,
        ], 401);

    } catch (\Exception $e) {
        \Log::error("Erreur lors de la connexion : " . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Erreur interne du serveur.',
        ], 500);
    }
}

    public function validerRegister(StoreOrUpdateUtilisateurRequest $request): JsonResponse
    {
        try {
            $user = $this->utilisateurService->register($request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Utilisateur enregistré avec succès.',
                'data' => $user,
            ]);
        } catch (Exception $e) {
            Log::error("Erreur enregistrement : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de l’inscription.',
            ], 500);
        }
    }

    public function logout()
    {
        Session::forget('utilisateur');
        Session::flush();

        return redirect()->route('admin.login');
    }

    // ===== CRUD ADMIN UTILISATEURS =====

    public function liste()
    {
        try {
            $utilisateurs = $this->utilisateurService->getAll();
            return view('utilisateur.liste', compact('utilisateurs'));
        } catch (Exception $e) {
            Log::error('Erreur liste utilisateurs : ' . $e->getMessage());
            return back()->withErrors('Impossible d’afficher les utilisateurs.');
        }
    }

    public function store(StoreOrUpdateUtilisateurRequest $request): JsonResponse
    {
        try {
            $user = $this->utilisateurService->create($request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Utilisateur ajouté avec succès.',
                'data' => $user,
            ]);
        } catch (Exception $e) {
            Log::error('Erreur ajout utilisateur : ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de l’ajout de l’utilisateur.',
            ], 500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $user = $this->utilisateurService->find($id);

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Utilisateur non trouvé.',
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $user,
            ]);
        } catch (Exception $e) {
            Log::error("Erreur récupération utilisateur : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Erreur serveur.',
            ], 500);
        }
    }

    public function update(StoreOrUpdateUtilisateurRequest $request, $id): JsonResponse
    {
        try {
            $this->utilisateurService->update($id, $request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Utilisateur mis à jour avec succès.',
            ]);
        } catch (Exception $e) {
            Log::error("Erreur modification utilisateur : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la modification.',
            ], 500);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $this->utilisateurService->delete($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Utilisateur supprimé avec succès.',
            ]);
        } catch (Exception $e) {
            Log::error("Erreur suppression utilisateur : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la suppression.',
            ], 500);
        }
    }
}
