<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrUpdateEmployeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'nom_complet' => 'required|string|max:255',
            'email'       => 'nullable|email|unique:employes,email',
            'telephone'   => 'nullable|string|max:20',
            'poste_id'    => 'nullable|integer|exists:postes,id',
        ];

        // En cas de mise à jour, ignorer l'email du même employé
        if ($this->isMethod('post') && $this->route('id')) {
            $rules['email'] = 'nullable|email|unique:employes,email,' . $this->route('id');
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nom_complet.required' => 'Le nom complet est obligatoire.',
            'email.email'          => 'L’adresse email n’est pas valide.',
            'email.unique'         => 'Cet email est déjà utilisé.',
            'poste_id.exists'      => 'Le poste sélectionné est invalide.',
        ];
    }
}
