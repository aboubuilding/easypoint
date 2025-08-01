<?php

namespace App\Services;

use App\Models\Utilisateur;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Exception;

class UtilisateurService
{
    /**
     * Récupérer tous les utilisateurs actifs
     */
    public function getAll(): Collection
    {
        return Utilisateur::where('etat', 1)->get();
    }

    /**
     * Trouver un utilisateur par ID
     */
    public function find(int $id): ?Utilisateur
    {
        return Utilisateur::find($id);
    }

    /**
     * Créer un nouvel utilisateur
     */
    public function create(array $data): Utilisateur
    {
        $data['password'] = Hash::make($data['password']);
        return Utilisateur::create($data);
    }

    /**
     * Mettre à jour un utilisateur existant
     */
    public function update(int $id, array $data): bool
    {
        $utilisateur = $this->find($id);

        if (!$utilisateur) {
            throw new Exception("Utilisateur non trouvé.");
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); // Ne pas modifier si vide
        }

        return $utilisateur->update($data);
    }

    /**
     * Supprimer un utilisateur
     */
    public function delete(int $id): bool
    {
        $utilisateur = $this->find($id);

        if (!$utilisateur) {
            throw new Exception("Utilisateur non trouvé.");
        }

        return $utilisateur->delete();
    }

    /**
     * Connexion personnalisée (authentifie et met en session)
     */
    public function login(array $credentials): bool|string
    {
        $utilisateur = Utilisateur::where('email', $credentials['email'])
            ->where('etat', 1)
            ->first();

        if (!$utilisateur) {
            return 'Email invalide ou compte inactif.';
        }

        if (!Hash::check($credentials['password'], $utilisateur->password)) {
            return 'Mot de passe incorrect.';
        }

        // Stocker manuellement en session
        Session::put('utilisateur', [
            'id'        => $utilisateur->id,
            'nom'       => $utilisateur->name,
            'email'     => $utilisateur->email,
           
        ]);

        return true;
    }

    /**
     * Inscription (registre un utilisateur)
     */
    public function register(array $data): Utilisateur
    {
        return $this->create($data);
    }


    public function logout()
{
    Session::forget('utilisateur');
    Session::flush();

    return redirect()->route('admin.login');
}
}
