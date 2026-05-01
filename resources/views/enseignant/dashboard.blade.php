@extends('layouts.app')
@section('title', 'Espace Enseignant')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">
        Bonjour, {{ auth()->user()->prenom }} 👋
    </h1>
    <p class="text-gray-500 text-sm mt-1">
        {{ auth()->user()->enseignant->grade ?? 'Enseignant' }}
        @if(auth()->user()->enseignant->specialite)
            — {{ auth()->user()->enseignant->specialite }}
        @endif
    </p>
</div>

{{-- Statistiques --}}
<div class="grid grid-cols-4 gap-4 mb-8">
    @php
        $cards = [
            ['label' => 'Total encadrés',  'value' => $stats['total_encadres'], 'color' => 'border-blue-500'],
            ['label' => 'En attente',       'value' => $stats['en_attente'],     'color' => 'border-yellow-500'],
            ['label' => 'Publiés',          'value' => $stats['publies'],        'color' => 'border-green-500'],
            ['label' => 'Jurys',            'value' => $stats['total_jury'],     'color' => 'border-purple-500'],
        ];
    @endphp
    @foreach($cards as $card)
        <div class="bg-white rounded-xl shadow p-5 border-l-4 {{ $card['color'] }}">
            <p class="text-xs text-gray-500 uppercase font-medium">{{ $card['label'] }}</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $card['value'] }}</p>
        </div>
    @endforeach
</div>

{{-- Navigation rapide --}}
<div class="grid grid-cols-2 gap-4 mb-8">
    <a href="{{ route('enseignant.encadres') }}"
       class="bg-white rounded-xl shadow p-5 hover:shadow-md transition flex items-center space-x-4">
        <div class="h-12 w-12 rounded-xl bg-blue-100 flex items-center justify-center">
            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <p class="font-semibold text-gray-800">Mes encadrements</p>
            <p class="text-sm text-gray-500">Mémoires que j'encadre</p>
        </div>
    </a>

    <a href="{{ route('enseignant.jury') }}"
       class="bg-white rounded-xl shadow p-5 hover:shadow-md transition flex items-center space-x-4">
        <div class="h-12 w-12 rounded-xl bg-purple-100 flex items-center justify-center">
            <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
            </svg>
        </div>
        <div>
            <p class="font-semibold text-gray-800">Mes jurys</p>
            <p class="text-sm text-gray-500">Mémoires où je suis juré</p>
        </div>
    </a>
</div>

{{-- Derniers mémoires encadrés --}}
<div class="bg-white rounded-2xl shadow p-6">
    <h2 class="font-bold text-gray-800 mb-4">Derniers mémoires encadrés</h2>
    @forelse($derniersMemoires as $memoire)
        <div class="flex items-center justify-between py-3 border-b last:border-0">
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
                </div>
                <p class="text-sm font-medium text-gray-800">{{ $memoire->titre }}</p>
                <p class="text-xs text-gray-500">
                    {{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}
                    — {{ $memoire->annee }}
                </p>
            </div>
            <a href="{{ route('enseignant.memoires.show', $memoire) }}"
               class="ml-4 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-xs transition">
                Voir
            </a>
        </div>
    @empty
        <p class="text-sm text-gray-400 text-center py-6">Aucun mémoire encadré pour l'instant</p>
    @endforelse
</div>
@endsection
