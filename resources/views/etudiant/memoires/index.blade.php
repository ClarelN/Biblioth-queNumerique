@extends('layouts.app')
@section('title', 'Mes mémoires')
@section('page-title', 'Mes mémoires')

@section('content')
@php
    $statColors = ['en_attente'=>'bg-amber-50 text-amber-500','valide'=>'bg-blue-50 text-blue-500','rejete'=>'bg-red-50 text-red-400','publie'=>'bg-emerald-50 text-emerald-500'];
    $statLabels = ['en_attente'=>'En attente','valide'=>'Validé','rejete'=>'Rejeté','publie'=>'Publié'];
@endphp

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-800">Mes mémoires</h1>
        <p class="text-slate-400 text-sm mt-0.5">Tous vos travaux déposés</p>
    </div>
    <a href="{{ route('etudiant.memoires.create') }}"
       class="inline-flex items-center space-x-2 bg-blue-400 hover:bg-blue-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition shadow-sm shadow-blue-100">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span>Nouveau dépôt</span>
    </a>
</div>

<div class="bg-white border border-blue-50 rounded-2xl overflow-hidden">
    <div class="divide-y divide-blue-50/50">
        @forelse($memoires as $m)
        <div class="flex items-center px-6 py-5 hover:bg-blue-50/20 transition">
            <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 mr-4">
                <svg class="h-5 w-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-700 truncate">{{ $m->titre }}</p>
                <div class="flex items-center gap-3 mt-1">
                    <span class="text-xs font-medium px-2.5 py-1 rounded-lg {{ $statColors[$m->statut] }}">
                        {{ $statLabels[$m->statut] }}
                    </span>
                    <span class="text-xs text-slate-400">{{ $m->filiere->nom }}</span>
                    <span class="text-xs text-slate-400">{{ $m->annee }}</span>
                    <span class="text-xs text-slate-400">Déposé le {{ $m->date_depot->format('d/m/Y') }}</span>
                </div>
                @if($m->validation && $m->validation->commentaire)
                <p class="text-xs text-slate-400 mt-1 truncate">
                    Commentaire : {{ Str::limit($m->validation->commentaire, 80) }}
                </p>
                @endif
            </div>
            <a href="{{ route('etudiant.memoires.show', $m) }}"
               class="ml-4 flex-shrink-0 bg-blue-50 hover:bg-blue-100 text-blue-400 px-4 py-2 rounded-xl text-xs font-semibold transition">
                Voir
            </a>
        </div>
        @empty
        <div class="px-6 py-16 text-center">
            <div class="h-12 w-12 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="h-6 w-6 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <p class="font-semibold text-slate-500">Aucun mémoire déposé</p>
            <a href="{{ route('etudiant.memoires.create') }}"
               class="inline-block mt-3 bg-blue-400 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-500 transition">
                Déposer mon premier mémoire
            </a>
        </div>
        @endforelse
    </div>
</div>
<div class="mt-4">{{ $memoires->links() }}</div>
@endsection
