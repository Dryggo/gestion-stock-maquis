<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        // true tant qu'il n'y a pas d'authentification
        return true;
    }

    public function rules(): array
    {
        $regles = [
            'nom'          => ['required', 'string', 'max:150'],
            'categorie_id' => ['required', 'exists:categories,id'],
            'prix'         => ['required', 'integer', 'min:0'],
            'seuil_alerte' => ['required', 'integer', 'min:0'],
            'description'  => ['nullable', 'string', 'max:500'],
        ];

        // Le stock n'est saisi qu'à la création ; ensuite il change par les mouvements
        if ($this->isMethod('post')) {
            $regles['stock'] = ['required', 'integer', 'min:0'];
        }

        return $regles;
    }

    public function messages(): array
    {
        return [
            'nom.required'          => 'Le nom est obligatoire.',
            'nom.max'               => 'Le nom ne doit pas dépasser 150 caractères.',
            'categorie_id.required' => 'Choisis une catégorie.',
            'categorie_id.exists'   => 'Cette catégorie n\'existe pas.',
            'prix.required'         => 'Le prix est obligatoire.',
            'prix.integer'          => 'Le prix doit être un nombre entier.',
            'prix.min'              => 'Le prix ne peut pas être négatif.',
            'stock.required'        => 'Le stock est obligatoire.',
            'stock.integer'         => 'Le stock doit être un nombre entier.',
            'stock.min'             => 'Le stock ne peut pas être négatif.',
            'seuil_alerte.required' => 'Le seuil d\'alerte est obligatoire.',
            'seuil_alerte.integer'  => 'Le seuil d\'alerte doit être un nombre entier.',
            'seuil_alerte.min'      => 'Le seuil d\'alerte ne peut pas être négatif.',
            'description.max'       => 'La description ne doit pas dépasser 500 caractères.',
        ];
    }
}
