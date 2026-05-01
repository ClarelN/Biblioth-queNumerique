@extends('layouts.app')
@section('title', 'Historique')
@section('page-title', 'Historique des validations')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-slate-800">Historique des décisions</h1>
    <p class="text-slate-400 text-sm mt-0.5">Toutes les décisions prises sur les dépôts</p>
</div>

<div class="bg-white border border-blue-50 rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-blue-50">
                <th class="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Mémoire</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Auteur</th>
                <th class="text-center px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Décision</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Admin</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Date</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Commentaire</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-blue-50/50">
            @forelse($validations as $v)
            <tr class="hover:bg-blue-50/20 transition">
                <td class="px-6 py-4">
                    <p class="text-sm font-semibold text-slate-700 line-clamp-1 max-w-[200px]">{{ $v->memoire->titre }}</p>
                    <p class="text-xs text-blue-300 mt-0.5">{{ $v->memoire->filiere->nom }}</p>
                </td>
                <td class="px-6 py-4 text-sm text-slate-500">
                    {{ $v->memoire->etudiant->user->prenom }} {{ $v->memoire->etudiant->user->nom }}
                </td>
                <td class="px-6 py-4 text-center">
                    @if($v->decision === 'approuve')
                        <span class="bg-emerald-50 text-emerald-500 text-xs font-semibold px-3 py-1.5 rounded-xl">Approuvé</span>
                    @else
                        <span class="bg-red-50 text-red-400 text-xs font-semibold px-3 py-1.5 rounded-xl">Rejeté</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-xs text-slate-500">
                    {{ $v->administrateur->prenom }} {{ $v->administrateur->nom }}
                </td>
                <td class="px-6 py-4 text-xs text-slate-400">
                    {{ $v->date_decision->format('d/m/Y') }}
                </td>
                <td class="px-6 py-4 text-xs text-slate-400 max-w-[160px]">
                    {{ Str::limit($v->commentaire, 60) ?? '—' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-16 text-center">
                    <p class="text-slate-400 font-medium">Aucune décision enregistrée</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $validations->links() }}</div>
@endsection
