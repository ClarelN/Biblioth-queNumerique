@extends('layouts.app')
@section('title', 'Validations')
@section('page-title', 'Validations en attente')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-800">Validations en attente</h1>
        <p class="text-slate-400 text-sm mt-0.5">
            <span class="font-semibold text-amber-500">{{ $memoires->total() }}</span> mémoire(s) nécessitent une décision
        </p>
    </div>
    <a href="{{ route('admin.validations.historique') }}"
       class="text-xs font-semibold text-blue-400 hover:text-blue-600 bg-blue-50 px-4 py-2 rounded-xl transition">
        Voir l'historique
    </a>
</div>

<div class="space-y-3">
    @forelse($memoires as $m)
    <div class="bg-white border border-blue-50 rounded-2xl p-5 hover:border-blue-200 hover:shadow-sm transition">
        <div class="flex items-start gap-4">
            <div class="h-10 w-10 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
                <svg class="h-5 w-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-700 mb-1">{{ $m->titre }}</p>
                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-400 mb-2">
                    <span class="flex items-center gap-1">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }}
                    </span>
                    <span>{{ $m->filiere->nom }}</span>
                    <span>Déposé le {{ $m->date_depot->format('d/m/Y') }}</span>
                    <span>{{ $m->versions->count() }} version(s)</span>
                </div>
                <p class="text-xs text-slate-400 line-clamp-2 mb-3">{{ Str::limit($m->resume, 180) }}</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($m->motsCles->take(4) as $mc)
                        <span class="bg-slate-50 text-slate-400 text-xs px-2.5 py-1 rounded-lg border border-slate-100">
                            {{ $mc->libelle }}
                        </span>
                    @endforeach
                </div>
            </div>
            <div class="flex flex-col gap-2 flex-shrink-0">
                <a href="{{ route('admin.validations.telecharger', $m) }}"
                   class="inline-flex items-center justify-center gap-1.5 bg-slate-50 hover:bg-slate-100 text-slate-500 px-3 py-2 rounded-xl text-xs font-medium transition border border-slate-100">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    PDF
                </a>
                <a href="{{ route('admin.validations.show', $m) }}"
                   class="bg-blue-400 hover:bg-blue-500 text-white px-4 py-2 rounded-xl text-xs font-semibold transition text-center shadow-sm shadow-blue-100">
                    Traiter
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white border border-blue-50 rounded-2xl p-16 text-center">
        <div class="h-12 w-12 bg-emerald-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="h-6 w-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <p class="font-semibold text-slate-600">Tout est à jour</p>
        <p class="text-slate-400 text-sm mt-1">Aucun mémoire en attente de validation</p>
    </div>
    @endforelse
</div>
<div class="mt-5">{{ $memoires->links() }}</div>
@endsection
