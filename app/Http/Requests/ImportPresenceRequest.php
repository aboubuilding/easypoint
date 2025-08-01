<?php



namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportPresenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fichier' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'fichier.required' => 'Le fichier Excel est requis.',
            'fichier.file'     => 'Veuillez sélectionner un fichier valide.',
            'fichier.mimes'    => 'Seuls les fichiers de type .xlsx, .xls ou .csv sont autorisés.',
            'fichier.max'      => 'Le fichier ne doit pas dépasser 10 Mo.',
        ];
    }
}
