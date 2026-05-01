<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemoireRequest extends FormRequest
{
    public function authorize(): bool
    {
        $memoire = $this->route('memoire');
        // Seul l'étudiant auteur peut modifier son mémoire
        return auth()->check()
            && auth()->user()->isEtudiant()
            && $memoire->etudiant->user_id === auth()->id();
    }

    public function rules(): array
    {
        return [
            'commentaire'  => ['required', 'string', 'max:500'],
            'fichier_pdf'  => [
                'required',
                'file',
                'mimes:pdf',
                'max:20480',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'commentaire.required' => 'Ajoutez un commentaire décrivant les modifications.',
            'fichier_pdf.required' => 'Le nouveau fichier PDF est obligatoire.',
            'fichier_pdf.mimes'    => 'Le fichier doit être au format PDF.',
            'fichier_pdf.max'      => 'Le fichier ne doit pas dépasser 20 MB.',
        ];
    }
}
