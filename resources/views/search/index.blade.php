@extends('layouts.app')
@section('title', 'Rechercher')
@section('page-title', 'Rechercher des mémoires')

@section('content')

{{-- Hero search --}}
<div class="bg-white border border-blue-50 rounded-2xl p-8 mb-6 text-center">
    <h1 class="text-xl font-bold text-slate-800 mb-1">Bibliothèque numérique</h1>
    <p class="text-slate-400 text-sm mb-6">Recherchez parmi les travaux académiques archivés</p>
    <form method="GET" action="{{ route('search.index') }}" class="max-w-xl mx-auto">
        <div class="flex items-center bg-[#F7F9FC] border border-blue-100 rounded-2xl px-5 py-3.5 space-x-3 focus-within:border-blue-300 focus-within:ring-4 focus-within:ring-blue-50 transition">
            <svg class="h-5 w-5 text-blue-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="q" value="{{ $query }}"
                   class="flex-1 bg-transparent text-sm text-slate-700 placeholder-blue-200 outline-none"
                   placeholder="Titre, résumé, mot-clé, auteur...">
            <button type="submit"
                    class="bg-blue-400 hover:bg-blue-500 text-white text-sm font-semibold px-5 py-2 rounded-xl transition shadow-sm shadow-blue-100">
                Rechercher
            </button>
        </div>
    </form>
</div>

<div class="flex gap-5">

    {{-- Filtres --}}
    <div class="w-56 flex-shrink-0">
        <form method="GET" action="{{ route('search.index') }}"
              class="bg-white border border-blue-50 rounded-2xl p-5 space-y-4 sticky top-20">
            @if($query)
                <input type="hidden" name="q" value="{{ $query }}">
            @endif

            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold text-slate-600 uppercase tracking-widest">Filtres</h3>
                <a href="{{ route('search.index') }}" class="text-xs text-blue-300 hover:text-blue-500 transition">Réinitialiser</a>
            </div>

            @php
                $filters = [
                    ['name'=>'filiere',   'label'=>'Filière',    'collection'=>$filieres,    'val_field'=>'id',      'txt_field'=>'nom'],
                    ['name'=>'encadreur', 'label'=>'Encadreur',  'collection'=>$enseignants, 'val_field'=>'id',      'txt_field'=>null],
                    ['name'=>'langue',    'label'=>'Langue',     'collection'=>$langues,     'val_field'=>null,      'txt_field'=>null],
                    ['name'=>'mot_cle',   'label'=>'Mot-clé',    'collection'=>$motsCles,    'val_field'=>'libelle', 'txt_field'=>'libelle'],
                ];
            @endphp

            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase tracking-widest">Filière</label>
                <select name="filiere"
                        class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-3 py-2.5 text-xs text-slate-600 outline-none focus:border-blue-300 transition">
                    <option value="">Toutes</option>
                    @foreach($filieres as $f)
                        <option value="{{ $f->id }}" {{ request('filiere') == $f->id ? 'selected' : '' }}>{{ $f->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase tracking-widest">Année</label>
                <select name="annee"
                        class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-3 py-2.5 text-xs text-slate-600 outline-none focus:border-blue-300 transition">
                    <option value="">Toutes</option>
                    @foreach($annees as $a)
                        <option value="{{ $a }}" {{ request('annee') == $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase tracking-widest">Encadreur</label>
                <select name="encadreur"
                        class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-3 py-2.5 text-xs text-slate-600 outline-none focus:border-blue-300 transition">
                    <option value="">Tous</option>
                    @foreach($enseignants as $e)
                        <option value="{{ $e->id }}" {{ request('encadreur') == $e->id ? 'selected' : '' }}>
                            {{ $e->user->prenom }} {{ $e->user->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase tracking-widest">Langue</label>
                <select name="langue"
                        class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-3 py-2.5 text-xs text-slate-600 outline-none focus:border-blue-300 transition">
                    <option value="">Toutes</option>
                    @foreach($langues as $l)
                        <option value="{{ $l }}" {{ request('langue') == $l ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase tracking-widest">Mot-clé</label>
                <select name="mot_cle"
                        class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-3 py-2.5 text-xs text-slate-600 outline-none focus:border-blue-300 transition">
                    <option value="">Tous</option>
                    @foreach($motsCles as $mc)
                        <option value="{{ $mc->libelle }}" {{ request('mot_cle') == $mc->libelle ? 'selected' : '' }}>
                            {{ $mc->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="w-full bg-blue-400 hover:bg-blue-500 text-white py-2.5 rounded-xl text-xs font-semibold transition shadow-sm shadow-blue-100">
                Appliquer les filtres
            </button>
        </form>
    </div>

    {{-- Résultats --}}
    <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm text-slate-500">
                <span class="font-bold text-slate-700">{{ $memoires->total() }}</span> résultat(s)
                @if($query) pour <span class="text-blue-400 font-medium">"{{ $query }}"</span> @endif
            </p>
        </div>

        <div class="space-y-3">
            @forelse($memoires as $memoire)
            <div class="bg-white border border-blue-50 rounded-2xl p-5 hover:border-blue-200 hover:shadow-sm transition group">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center flex-wrap gap-2 mb-2">
                            <span class="bg-blue-50 text-blue-400 text-xs font-semibold px-3 py-1 rounded-xl">
                                {{ $memoire->filiere->nom }}
                            </span>
                            <span class="text-slate-300 text-xs">{{ $memoire->annee }}</span>
                            <span class="text-slate-300 text-xs">·</span>
                            <span class="text-slate-300 text-xs">{{ $memoire->langue }}</span>
                            @if($memoire->visibilite === 'restreint')
                                <span class="bg-amber-50 text-amber-400 text-xs font-medium px-2 py-0.5 rounded-lg">Restreint</span>
                            @endif
                        </div>
                        <a href="{{ route('search.show', $memoire) }}"
                           class="text-base font-semibold text-slate-800 hover:text-blue-500 transition block mb-1 truncate">
                            {{ $memoire->titre }}
                        </a>
                        <p class="text-sm text-slate-400 mb-3 line-clamp-2">{{ Str::limit($memoire->resume, 160) }}</p>
                        <div class="flex items-center gap-4 text-xs text-slate-400">
                            <span class="flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 7v-3"/>
                                </svg>
                                {{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}
                            </span>
                        </div>
                        @if($memoire->motsCles->count() > 0)
                        <div class="flex flex-wrap gap-1.5 mt-3">
                            @foreach($memoire->motsCles->take(5) as $mc)
                                <span class="bg-slate-50 text-slate-400 text-xs px-2.5 py-1 rounded-lg border border-slate-100">
                                    {{ $mc->libelle }}
                                </span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    <a href="{{ route('search.show', $memoire) }}"
                       class="flex-shrink-0 bg-blue-50 hover:bg-blue-100 text-blue-400 px-4 py-2.5 rounded-xl text-xs font-semibold transition">
                        Consulter
                    </a>
                </div>
            </div>
            @empty
            <div class="bg-white border border-blue-50 rounded-2xl p-16 text-center">
                <div class="h-12 w-12 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="h-6 w-6 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <p class="font-semibold text-slate-600">Aucun résultat trouvé</p>
                <p class="text-slate-400 text-sm mt-1">Essayez d'autres mots-clés ou réinitialisez les filtres</p>
            </div>
            @endforelse
        </div>
        <div class="mt-5">{{ $memoires->links() }}</div>
    </div>
</div>
@endsection
