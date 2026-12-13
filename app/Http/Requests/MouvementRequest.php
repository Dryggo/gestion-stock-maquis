<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Produit;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class MouvementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // 'exists:produits,id' : le produit doit exister dans la table produits.
        //Rule::in(['entree', 'sortie']) : le type doit être l'une de ces deux valeurs, comme ton enum en base.

        return [
            'produit_id' => ['required', 'integer', 'exists:produits,id'],
            'type'       => ['required', Rule::in(['entree', 'sortie'])],
            'quantite'   => ['required', 'integer', 'min:1'],
            'motif'      => ['nullable', 'string', 'max:255'],

        ];
    }

    // withValidator($validator) : une méthode que Laravel appelle pour ajouter des vérifications.
    public function withValidator(Validator $validator): void
    {
        // $validator->after(function ...) : le code s'exécute après les règles ordinaires.
        $validator->after(function ($validator) {
            // on ne vérifie le stock que si le reste est valide, et seulement pour une sortie.
            //  Sans cela, on chercherait un produit avec un identifiant invalide.
            if ($validator->errors()->isNotEmpty() || $this->input('type') !== 'sortie') {
                return;
            }

            $produit = Produit::find($this->input('produit_id'));

            if ($produit && (int) $this->input('quantite') > $produit->stock) {
                $validator->errors()->add(
                    'quantite',
                    "Stock insuffisant : il reste seulement {$produit->stock} en stock."
                );
            }
        });
    }
    public function messages(): array
    {
        return [
            'produit_id.required' => 'Choisis un produit.',
            'produit_id.exists'   => 'Ce produit n\'existe pas.',
            'type.required'       => 'Choisis le type de mouvement.',
            'type.in'             => 'Le type doit être une entrée ou une sortie.',
            'quantite.required'   => 'La quantité est obligatoire.',
            'quantite.integer'    => 'La quantité doit être un nombre entier.',
            'quantite.min'        => 'La quantité doit être d\'au moins 1.',
            'motif.max'           => 'Le motif ne doit pas dépasser 255 caractères.',
        ];
    }
}
