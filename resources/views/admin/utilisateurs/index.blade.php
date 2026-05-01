@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('page-title', 'Gestion des utilisateurs')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-slate-800">Utilisateurs</h1>
    <p class="text-slate-400 text-sm mt-0.5">Tous les comptes enregistrés</p>
</div>

<div class="bg-white border border-blue-50 rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-blue-50">
                <th class="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Utilisateur</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Rôle</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Filière / Spécialité</th>
                <th class="text-center px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Statut</th>
                <th class="px-6 py-4"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-blue-50/50">
            @foreach($utilisateurs as $u)
            <tr class="hover:bg-blue-50/20 transition">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="h-9 w-9 rounded-full bg-gradient-to-br from-blue-200 to-blue-400
                                    flex items-center justify-center flex-shrink-0">
                            <span class="text-white text-xs font-bold">
                                {{ strtoupper(substr($u->prenom,0,1)) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-700">{{ $u->prenom }} {{ $u->nom }}</p>
                            <p class="text-xs text-slate-400">{{ $u->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    @php
                        $rc = ['etudiant'=>'bg-blue-50 text-blue-400','enseignant'=>'bg-violet-50 text-violet-400','administrateur'=>'bg-rose-50 text-rose-400'];
                    @endphp
                    <span class="text-xs font-semibold px-3 py-1.5 rounded-xl {{ $rc[$u->role] }}">
                        {{ ucfirst($u->role) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-xs text-slate-400">
                    @if($u->isEtudiant() && $u->etudiant)
                        {{ $u->etudiant->filiere->nom ?? '—' }}
                        <span class="text-slate-300 ml-1">· {{ $u->etudiant->matricule }}</span>
                    @elseif($u->isEnseignant() && $u->enseignant)
                        {{ $u->enseignant->specialite ?? '—' }}
                    @else
                        —
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    @if($u->email_verified_at)
                        <span class="bg-emerald-50 text-emerald-500 text-xs font-semibold px-3 py-1.5 rounded-xl">Actif</span>
                    @else
                        <span class="bg-slate-50 text-slate-400 text-xs font-semibold px-3 py-1.5 rounded-xl">Inactif</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    @if($u->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.utilisateurs.toggle', $u) }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="text-xs font-semibold transition
                                       {{ $u->email_verified_at
                                           ? 'text-red-400 hover:text-red-600'
                                           : 'text-emerald-500 hover:text-emerald-700' }}">
                            {{ $u->email_verified_at ? 'Désactiver' : 'Activer' }}
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $utilisateurs->links() }}</div>
@endsection
