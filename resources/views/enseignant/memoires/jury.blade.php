@extends('layouts.app')
@section('title', 'Mes jurys')

@section('content')
<h1 class="text-2xl font-bold text-gray-900 mb-6">Mémoires où je suis juré</h1>

@forelse($memoires as $memoire)
    <div class="bg-white rounded-xl shadow p-5 mb-4">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center space-x-2 mb-1">
                    <span class="bg-purple-100 text-purple-700 text-xs px-2 py-0.5 rounded-full font-medium">
                        {{ ucfirst($memoire->pivot->role_jury) }}
                    </span>
                    <span class="text-xs text-gray-400">{{ $memoire->filiere->nom }}</span>
                    <span class="text-xs text-gray-400">{{ $memoire->annee }}</span>
                </div>
                <p class="font-semibold text-gray-800 mb-1">{{ $memoire->titre }}</p>
                <p class="text-xs text-gray-500">
                    Auteur : {{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}
                </p>
            </div>
            <a href="{{ route('enseignant.memoires.show', $memoire) }}"
               class="ml-4 bg-purple-50 hover:bg-purple-100 text-purple-700 px-4 py-2 rounded-lg text-sm transition flex-shrink-0">
                Consulter
            </a>
        </div>
    </div>
@empty
    <div class="bg-white rounded-xl shadow p-12 text-center">
        <p class="text-gray-500">Vous n'êtes membre d'aucun jury pour l'instant.</p>
    </div>
@endforelse

{{ $memoires->links() }}
@endsection
