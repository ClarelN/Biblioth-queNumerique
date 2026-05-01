<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemoireRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Seul un étudiant connecté peut déposer
        return auth()->check() && auth()->user()->isEtudiant();
    }

    public function rules(): array
    {
        return [
            'titre'         => ['required', 'string', 'max:255'],
            'resume'        => ['required', 'string', 'min:100', 'max:2000'],
            'annee'         => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
            'langue'        => ['required', 'string', 'max:50'],
            'visibilite'    => ['required', 'in:public,prive,restreint'],
            'enseignant_id' => ['required', 'exists:enseignants,id'],
            'filiere_id'    => ['required', 'exists:filieres,id'],
            'mots_cles'     => ['required', 'array', 'min:2', 'max:10'],
            'mots_cles.*'   => ['required', 'string', 'max:100'],
            'fichier_pdf'   => [
                'required',
                'file',
                'mimes:pdf',
                'max:20480', // 20 MB max
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required'          => 'Le titre du mémoire est obligatoire.',
            'resume.min'              => 'Le résumé doit contenir au moins 100 caractères.',
            'enseignant_id.required'  => 'Vous devez sélectionner un encadreur.',
            'enseignant_id.exists'    => 'Cet encadreur n\'existe pas.',
            'filiere_id.required'     => 'Vous devez sélectionner une filière.',
            'mots_cles.min'           => 'Ajoutez au moins 2 mots-clés.',
            'mots_cles.max'           => 'Maximum 10 mots-clés autorisés.',
            'fichier_pdf.required'    => 'Le fichier PDF est obligatoire.',
            'fichier_pdf.mimes'       => 'Le fichier doit être au format PDF.',
            'fichier_pdf.max'         => 'Le fichier ne doit pas dépasser 20 MB.',
        ];
    }
}
