@extends('layouts.app')
@section('title', $memoire->titre)
@section('page-title', 'Détail du mémoire')

@section('content')
<div class="max-w-4xl">

    <a href="{{ url()->previous() }}"
       class="inline-flex items-center space-x-2 text-slate-400 hover:text-blue-400 text-sm mb-5 transition">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        <span>Retour</span>
    </a>

    <div class="bg-white border border-blue-50 rounded-2xl p-8 mb-5">

        {{-- Tags en-tête --}}
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <span class="bg-blue-50 text-blue-400 text-xs font-semibold px-3 py-1.5 rounded-xl">
                {{ $memoire->filiere->nom }}
            </span>
            <span class="bg-slate-50 text-slate-400 text-xs px-3 py-1.5 rounded-xl">{{ $memoire->annee }}</span>
            <span class="bg-slate-50 text-slate-400 text-xs px-3 py-1.5 rounded-xl">{{ $memoire->langue }}</span>
            <span class="bg-emerald-50 text-emerald-400 text-xs font-medium px-3 py-1.5 rounded-xl">Publié</span>
        </div>

        <h1 class="text-2xl font-bold text-slate-800 mb-6 leading-snug">{{ $memoire->titre }}</h1>

        {{-- Infos grille --}}
        <div class="grid grid-cols-2 gap-5 mb-6 p-5 bg-[#F7F9FC] rounded-2xl">
            <div>
                <p class="text-xs text-slate-400 mb-1 font-medium uppercase tracking-widest">Auteur</p>
                <p class="text-sm font-semibold text-slate-700">
                    {{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}
                </p>
            </div>
            <div>
                <p class="text-xs text-slate-400 mb-1 font-medium uppercase tracking-widest">Encadreur</p>
                <p class="text-sm font-semibold text-slate-700">
                    {{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}
                    @if($memoire->encadreur->grade)
                        <span class="text-slate-400 font-normal text-xs ml-1">{{ $memoire->encadreur->grade }}</span>
                    @endif
                </p>
            </div>
            <div>
                <p class="text-xs text-slate-400 mb-1 font-medium uppercase tracking-widest">Date de dépôt</p>
                <p class="text-sm font-semibold text-slate-700">{{ $memoire->date_depot->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 mb-1 font-medium uppercase tracking-widest">Versions</p>
                <p class="text-sm font-semibold text-slate-700">{{ $memoire->versions->count() }} version(s)</p>
            </div>
        </div>

        {{-- Résumé --}}
        <div class="mb-6">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Résumé</p>
            <p class="text-slate-600 text-sm leading-relaxed">{{ $memoire->resume }}</p>
        </div>

        {{-- Mots-clés --}}
        @if($memoire->motsCles->count() > 0)
        <div class="mb-6">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Mots-clés</p>
            <div class="flex flex-wrap gap-2">
                @foreach($memoire->motsCles as $mc)
                    <a href="{{ route('search.index', ['mot_cle' => $mc->libelle]) }}"
                       class="bg-blue-50 text-blue-400 text-xs font-medium px-3 py-1.5 rounded-xl hover:bg-blue-100 transition">
                        {{ $mc->libelle }}
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Jury --}}
        @if($memoire->jury->count() > 0)
        <div class="mb-6">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Jury</p>
            <div class="flex flex-wrap gap-2">
                @foreach($memoire->jury as $j)
                    <span class="bg-slate-50 text-slate-500 text-xs px-3 py-1.5 rounded-xl border border-slate-100">
                        {{ $j->user->prenom }} {{ $j->user->nom }}
                        <span class="text-slate-300 ml-1">· {{ ucfirst($j->pivot->role_jury) }}</span>
                    </span>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Actions --}}
        <div class="pt-5 border-t border-blue-50 flex flex-wrap gap-2">
            @auth
                <a href="{{ route('search.telecharger', $memoire) }}"
                   class="inline-flex items-center space-x-2 bg-blue-400 hover:bg-blue-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition shadow-sm shadow-blue-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Télécharger PDF</span>
                </a>
                <a href="{{ route('search.exporter', [$memoire, 'apa']) }}"
                   class="inline-flex items-center space-x-2 bg-slate-50 hover:bg-slate-100 text-slate-500 px-4 py-2.5 rounded-xl text-sm font-medium transition border border-slate-100">
                    <span>Export APA</span>
                </a>
                <a href="{{ route('search.exporter', [$memoire, 'bibtex']) }}"
                   class="inline-flex items-center space-x-2 bg-slate-50 hover:bg-slate-100 text-slate-500 px-4 py-2.5 rounded-xl text-sm font-medium transition border border-slate-100">
                    <span>Export BibTeX</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="text-sm text-blue-400 hover:text-blue-600 transition font-medium">
                    Connectez-vous pour télécharger ce mémoire
                </a>
            @endauth
        </div>
    </div>

    {{-- Similaires --}}
    @if($similaires->count() > 0)
    <div class="bg-white border border-blue-50 rounded-2xl p-6">
        <h2 class="font-bold text-slate-700 text-sm mb-4">Mémoires similaires</h2>
        <div class="grid grid-cols-2 gap-3">
            @foreach($similaires as $s)
                <a href="{{ route('search.show', $s) }}"
                   class="border border-blue-50 hover:border-blue-200 rounded-xl p-4 transition hover:shadow-sm">
                    <span class="text-xs text-blue-400 font-medium">{{ $s->filiere->nom }}</span>
                    <p class="text-sm font-semibold text-slate-700 mt-1 line-clamp-2 leading-snug">{{ $s->titre }}</p>
                    <p class="text-xs text-slate-400 mt-2">
                        {{ $s->etudiant->user->prenom }} {{ $s->etudiant->user->nom }} · {{ $s->annee }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
