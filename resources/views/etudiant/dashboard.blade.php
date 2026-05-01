@extends('layouts.app')
@section('title', 'Mon espace')
@section('page-title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-slate-800">Bonjour, {{ auth()->user()->prenom }}</h1>
    <p class="text-slate-400 text-sm mt-0.5">Bienvenue dans votre espace de dépôt académique</p>
</div>

{{-- Stats --}}
@php
    $etudiant = auth()->user()->etudiant;
@endphp
<div class="grid grid-cols-3 gap-4 mb-6">
    @php
        $dcards = [
            ['label'=>'Total déposés',  'val'=>$etudiant->memoires()->count(),                          'bg'=>'bg-blue-50',    'ic'=>'text-blue-400',    'path'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['label'=>'En attente',     'val'=>$etudiant->memoires()->where('statut','en_attente')->count(), 'bg'=>'bg-amber-50', 'ic'=>'text-amber-400', 'path'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label'=>'Publiés',        'val'=>$etudiant->memoires()->where('statut','publie')->count(),     'bg'=>'bg-emerald-50','ic'=>'text-emerald-400','path'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];
    @endphp
    @foreach($dcards as $c)
    <div class="stat-card bg-white border border-blue-50 rounded-2xl p-5">
        <div class="h-9 w-9 rounded-xl {{ $c['bg'] }} flex items-center justify-center mb-3">
            <svg class="h-4 w-4 {{ $c['ic'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c['path'] }}"/>
            </svg>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $c['val'] }}</p>
        <p class="text-xs text-slate-400 mt-0.5">{{ $c['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- Mémoires récents --}}
<div class="bg-white border border-blue-50 rounded-2xl">
    <div class="flex items-center justify-between px-6 py-5 border-b border-blue-50">
        <div>
            <h2 class="font-semibold text-slate-700 text-sm">Mes mémoires récents</h2>
            <p class="text-xs text-slate-400 mt-0.5">Derniers travaux déposés</p>
        </div>
        <a href="{{ route('etudiant.memoires.create') }}"
           class="inline-flex items-center space-x-2 bg-blue-400 hover:bg-blue-500 text-white px-4 py-2 rounded-xl text-xs font-semibold transition shadow-sm shadow-blue-100">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Nouveau dépôt</span>
        </a>
    </div>

    @php
        $memoires = auth()->user()->etudiant->memoires()
            ->with(['filiere','validation'])->latest()->take(5)->get();
        $statColors = ['en_attente'=>'bg-amber-50 text-amber-500','valide'=>'bg-blue-50 text-blue-500','rejete'=>'bg-red-50 text-red-400','publie'=>'bg-emerald-50 text-emerald-500'];
        $statLabels = ['en_attente'=>'En attente','valide'=>'Validé','rejete'=>'Rejeté','publie'=>'Publié'];
    @endphp

    <div class="divide-y divide-blue-50/50">
        @forelse($memoires as $m)
        <div class="flex items-center px-6 py-4 hover:bg-blue-50/20 transition">
            <div class="h-9 w-9 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 mr-4">
                <svg class="h-4 w-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-slate-700 truncate">{{ $m->titre }}</p>
                <div class="flex items-center gap-2 mt-0.5">
                    <span class="text-xs {{ $statColors[$m->statut] }} font-medium px-2 py-0.5 rounded-lg">
                        {{ $statLabels[$m->statut] }}
                    </span>
                    <span class="text-xs text-slate-400">{{ $m->filiere->nom }}</span>
                </div>
            </div>
            <a href="{{ route('etudiant.memoires.show', $m) }}"
               class="ml-3 flex-shrink-0 text-xs font-medium text-blue-400 hover:text-blue-600 transition">
                Voir
            </a>
        </div>
        @empty
        <div class="px-6 py-12 text-center">
            <div class="h-10 w-10 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <svg class="h-5 w-5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-slate-500">Aucun mémoire déposé</p>
            <a href="{{ route('etudiant.memoires.create') }}"
               class="inline-block mt-3 text-xs text-blue-400 hover:text-blue-600 font-medium transition">
                Déposer mon premier mémoire
            </a>
        </div>
        @endforelse
    </div>
</div>
@endsection
