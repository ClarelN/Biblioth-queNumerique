@extends('layouts.app')
@section('title', $memoire->titre)

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('enseignant.encadres') }}"
       class="text-sm text-blue-600 hover:underline mb-4 inline-block">
        ← Retour
    </a>

    <div class="bg-white rounded-2xl shadow p-8">
        <div class="flex items-center space-x-2 mb-3">
            <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-medium">
                {{ $memoire->filiere->nom }}
            </span>
            <span class="text-gray-400 text-xs">{{ $memoire->annee }}</span>
            <span class="text-gray-400 text-xs">{{ $memoire->langue }}</span>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-5">{{ $memoire->titre }}</h1>

        <div class="grid grid-cols-2 gap-4 text-sm mb-5">
            <div>
                <span class="text-gray-500">Auteur</span>
                <p class="font-medium text-gray-800">
                    {{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}
                </p>
                <p class="text-xs text-gray-400">{{ $memoire->etudiant->user->email }}</p>
            </div>
            <div>
                <span class="text-gray-500">Matricule</span>
                <p class="font-medium text-gray-800">{{ $memoire->etudiant->matricule }}</p>
            </div>
            <div>
                <span class="text-gray-500">Date de dépôt</span>
                <p class="font-medium text-gray-800">{{ $memoire->date_depot->format('d/m/Y') }}</p>
            </div>
            <div>
                <span class="text-gray-500">Statut</span>
                @php
                    $couleurs = [
                        'en_attente' => 'bg-yellow-100 text-yellow-700',
                        'valide'     => 'bg-blue-100 text-blue-700',
                        'rejete'     => 'bg-red-100 text-red-700',
                        'publie'     => 'bg-green-100 text-green-700',
                    ];
                    $labels = [
                        'en_attente' => 'En attente',
                        'valide'     => 'Validé',
                        'rejete'     => 'Rejeté',
                        'publie'     => 'Publié',
                    ];
                @endphp
                <span class="text-xs px-3 py-1 rounded-full font-medium {{ $couleurs[$memoire->statut] }}">
                    {{ $labels[$memoire->statut] }}
                </span>
            </div>
        </div>

        <div class="bg-gray-50 rounded-xl p-5 mb-5">
            <h2 class="font-semibold text-gray-800 mb-2">Résumé</h2>
            <p class="text-gray-600 text-sm leading-relaxed">{{ $memoire->resume }}</p>
        </div>

        <div class="flex flex-wrap gap-2 mb-5">
            @foreach($memoire->motsCles as $mc)
                <span class="bg-blue-50 text-blue-700 text-xs px-3 py-1 rounded-full">
                    {{ $mc->libelle }}
                </span>
            @endforeach
        </div>

        {{-- Historique des versions --}}
        <div class="mb-5">
            <h2 class="font-semibold text-gray-800 mb-3">Historique des versions</h2>
            @foreach($memoire->versions as $v)
                <div class="flex items-center justify-between bg-gray-50 rounded-lg px-4 py-3 mb-2">
                    <div>
                        <span class="text-sm font-medium text-gray-700">Version {{ $v->numero }}</span>
                        <span class="text-xs text-gray-400 ml-2">{{ $v->date_maj->format('d/m/Y') }}</span>
                    </div>
                    <span class="text-xs text-gray-500">{{ $v->commentaire ?? 'Version initiale' }}</span>
                </div>
            @endforeach
        </div>

        {{-- Décision de validation si existante --}}
        @if($memoire->validation)
            <div class="border rounded-xl p-4 mb-5
                {{ $memoire->validation->decision === 'approuve'
                    ? 'border-green-200 bg-green-50'
                    : 'border-red-200 bg-red-50' }}">
                <p class="font-semibold text-sm
                    {{ $memoire->validation->decision === 'approuve'
                        ? 'text-green-700' : 'text-red-700' }}">
                    {{ $memoire->validation->decision === 'approuve' ? '✅ Approuvé' : '❌ Rejeté' }}
                    le {{ $memoire->validation->date_decision->format('d/m/Y') }}
                </p>
                @if($memoire->validation->commentaire)
                    <p class="text-sm text-gray-600 mt-1">{{ $memoire->validation->commentaire }}</p>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
