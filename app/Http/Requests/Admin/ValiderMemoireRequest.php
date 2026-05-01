<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ValiderMemoireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdministrateur();
    }

    public function rules(): array
    {
        return [
            'decision'    => ['required', 'in:approuve,rejete'],
            'commentaire' => [
                // Commentaire obligatoire uniquement en cas de rejet
                'required_if:decision,rejete',
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'decision.required'        => 'La décision est obligatoire.',
            'decision.in'              => 'La décision doit être approuve ou rejete.',
            'commentaire.required_if'  => 'Le motif est obligatoire en cas de rejet.',
        ];
    }
}
