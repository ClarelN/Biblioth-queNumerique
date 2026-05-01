<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfService
{
    /*
    |--------------------------------------------------------------------------
    | PdfService
    |--------------------------------------------------------------------------
    | Gère toutes les opérations sur les fichiers PDF :
    | stockage sécurisé, vérification intégrité, suppression.
    */

    // Stocke le PDF et retourne le chemin
    public function stocker(UploadedFile $fichier, string $titre): string
    {
        // Nom unique : slug du titre + timestamp + extension
        $nomFichier = Str::slug($titre) . '_' . time() . '.pdf';
        $chemin = $fichier->storeAs('', $nomFichier, 'memoires');
        return $chemin;
    }

    // Vérifie que le fichier est un vrai PDF non corrompu
    public function estValide(UploadedFile $fichier): bool
    {
        // Lire les 4 premiers octets — un PDF commence par %PDF
        $handle = fopen($fichier->getPathname(), 'rb');
        $entete = fread($handle, 4);
        fclose($handle);

        return $entete === '%PDF';
    }

    // Vérifie que le PDF contient du texte (pas une image scannée vide)
    public function contientDuTexte(UploadedFile $fichier): bool
    {
        $contenu = file_get_contents($fichier->getPathname());
        // Cherche des balises de texte PDF standard
        return str_contains($contenu, '/Text') || str_contains($contenu, 'BT ');
    }

    // Supprime un fichier PDF du stockage
    public function supprimer(string $chemin): bool
    {
        return Storage::disk('memoires')->delete($chemin);
    }

    // Retourne le PDF pour téléchargement (stream sécurisé)
    public function telecharger(string $chemin, string $nom)
    {
        return Storage::disk('memoires')->download($chemin, $nom . '.pdf');
    }
}
