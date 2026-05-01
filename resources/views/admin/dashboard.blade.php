@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="mb-7">
    <h1 class="text-xl font-bold text-slate-800">Tableau de bord</h1>
    <p class="text-slate-400 text-sm mt-0.5">Vue d'ensemble de la bibliothèque numérique</p>
</div>

{{-- Stat cards --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-7">
    @php
        $cards = [
            ['label'=>'Total mémoires',  'value'=>$stats['total_memoires'],   'bg'=>'bg-blue-50',    'ic'=>'text-blue-400',
             'path'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['label'=>'En attente',       'value'=>$stats['en_attente'],       'bg'=>'bg-amber-50',   'ic'=>'text-amber-400',
             'path'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label'=>'Publiés',          'value'=>$stats['valides'],          'bg'=>'bg-emerald-50', 'ic'=>'text-emerald-400',
             'path'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label'=>'Rejetés',          'value'=>$stats['rejetes'],          'bg'=>'bg-red-50',     'ic'=>'text-red-400',
             'path'=>'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label'=>'Étudiants',        'value'=>$stats['total_etudiants'], 'bg'=>'bg-violet-50',  'ic'=>'text-violet-400',
             'path'=>'M12 14l9-5-9-5-9 5 9 5zm0 7v-3m0 0l-4.35-2.392'],
            ['label'=>'Enseignants',      'value'=>$stats['total_enseignants'],'bg'=>'bg-sky-50',    'ic'=>'text-sky-400',
             'path'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0'],
        ];
    @endphp
    @foreach($cards as $c)
    <div class="stat-card bg-white rounded-2xl border border-blue-50 p-5">
        <div class="flex items-center space-x-3 mb-3">
            <div class="h-9 w-9 rounded-xl {{ $c['bg'] }} flex items-center justify-center flex-shrink-0">
                <svg class="h-4 w-4 {{ $c['ic'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c['path'] }}"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $c['value'] }}</p>
        <p class="text-xs text-slate-400 mt-0.5">{{ $c['label'] }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

    {{-- Dépôts en attente --}}
    <div class="lg:col-span-3 bg-white rounded-2xl border border-blue-50">
        <div class="flex items-center justify-between px-6 py-5 border-b border-blue-50">
            <div>
                <h2 class="font-semibold text-slate-700 text-sm">Dépôts en attente</h2>
                <p class="text-xs text-slate-400 mt-0.5">Mémoires nécessitant une décision</p>
            </div>
            <a href="{{ route('admin.validations.index') }}"
               class="text-xs font-semibold text-blue-400 hover:text-blue-600 transition bg-blue-50 px-3 py-1.5 rounded-xl">
                Voir tout
            </a>
        </div>
        <div class="divide-y divide-blue-50/50">
            @forelse($stats['derniers_depots'] as $d)
            <div class="flex items-center px-6 py-4 hover:bg-blue-50/30 transition group">
                <div class="h-9 w-9 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 mr-4">
                    <svg class="h-4 w-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-700 truncate">{{ $d->titre }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">
                        {{ $d->etudiant->user->prenom }} {{ $d->etudiant->user->nom }}
                        <span class="text-blue-200 mx-1">·</span>
                        {{ $d->filiere->nom }}
                    </p>
                </div>
                <a href="{{ route('admin.validations.show', $d) }}"
                   class="flex-shrink-0 text-xs font-semibold bg-amber-50 text-amber-500
                          hover:bg-amber-100 px-3 py-1.5 rounded-xl transition ml-3">
                    Traiter
                </a>
            </div>
            @empty
            <div class="px-6 py-12 text-center">
                <div class="h-10 w-10 rounded-2xl bg-emerald-50 flex items-center justify-center mx-auto mb-3">
                    <svg class="h-5 w-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-500">Tout est à jour</p>
                <p class="text-xs text-slate-300 mt-1">Aucun dépôt en attente</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Sidebar stats --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Filières --}}
        <div class="bg-white rounded-2xl border border-blue-50 p-6">
            <h2 class="font-semibold text-slate-700 text-sm mb-1">Filières actives</h2>
            <p class="text-xs text-slate-400 mb-5">Par volume de mémoires</p>
            @php $max = $stats['par_filiere']->max('memoires_count') ?: 1; @endphp
            <div class="space-y-4">
                @foreach($stats['par_filiere'] as $f)
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-slate-600 truncate max-w-[150px]">{{ $f->nom }}</span>
                        <span class="text-xs font-bold text-slate-600 ml-2">{{ $f->memoires_count }}</span>
                    </div>
                    <div class="h-1.5 bg-blue-50 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-300 rounded-full"
                             style="width: {{ ($f->memoires_count / $max) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Par année --}}
        <div class="bg-white rounded-2xl border border-blue-50 p-6">
            <h2 class="font-semibold text-slate-700 text-sm mb-1">Par année</h2>
            <p class="text-xs text-slate-400 mb-4">Dépôts par promotion</p>
            <div class="space-y-2.5">
                @foreach($stats['par_annee']->take(5) as $a)
                <div class="flex items-center justify-between py-2 border-b border-blue-50 last:border-0">
                    <span class="text-sm font-medium text-slate-600">{{ $a->annee }}</span>
                    <span class="bg-blue-50 text-blue-400 text-xs font-semibold px-3 py-1 rounded-xl">
                        {{ $a->total }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
