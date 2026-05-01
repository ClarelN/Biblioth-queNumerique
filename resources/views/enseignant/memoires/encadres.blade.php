@extends('layouts.app')
@section('title', 'Mes encadrements')

@section('content')
<h1 class="text-2xl font-bold text-gray-900 mb-6">Mes mémoires encadrés</h1>

@forelse($memoires as $memoire)
    <div class="bg-white rounded-xl shadow p-5 mb-4">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center space-x-2 mb-1">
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
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $couleurs[$memoire->statut] }}">
                        {{ $labels[$memoire->statut] }}
                    </span>
                    <span class="text-xs text-gray-400">{{ $memoire->filiere->nom }}</span>
                    <span class="text-xs text-gray-400">{{ $memoire->annee }}</span>
                </div>

                <p class="font-semibold text-gray-800 mb-1">{{ $memoire->titre }}</p>

                <div class="flex items-center space-x-4 text-xs text-gray-500 mb-2">
                    <span>👤 {{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}</span>
                    <span>📅 {{ $memoire->date_depot->format('d/m/Y') }}</span>
                    <span>📄 {{ $memoire->versions->count() }} version(s)</span>
                </div>

                <div class="flex flex-wrap gap-1">
                    @foreach($memoire->motsCles->take(5) as $mc)
                        <span class="bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded-full">
                            {{ $mc->libelle }}
                        </span>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('enseignant.memoires.show', $memoire) }}"
               class="ml-4 bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-2 rounded-lg text-sm transition flex-shrink-0">
                Consulter
            </a>
        </div>
    </div>
@empty
    <div class="bg-white rounded-xl shadow p-12 text-center">
        <p class="text-gray-500">Aucun mémoire encadré pour l'instant.</p>
    </div>
@endforelse

{{ $memoires->links() }}
@endsection
