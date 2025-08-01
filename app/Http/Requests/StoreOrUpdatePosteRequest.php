<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrUpdatePosteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $posteId = $this->route('id');

        return [
            'intitule' => 'required|string|max:255|unique:postes,intitule,' . $posteId,
            'description' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'intitule.required' => 'Le nom du poste est obligatoire.',
            'intitule.unique' => 'Ce poste existe déjà.',
            'intitule.max' => 'Le nom du poste ne doit pas dépasser 255 caractères.',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères.',
        ];
    }
}
