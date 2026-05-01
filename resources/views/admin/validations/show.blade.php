@extends('layouts.app')
@section('title', 'Traiter le mémoire')
@section('page-title', 'Décision de validation')

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.validations.index') }}"
       class="inline-flex items-center gap-2 text-slate-400 hover:text-blue-400 text-sm mb-5 transition">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour aux validations
    </a>

    <div class="grid grid-cols-3 gap-5">

        {{-- Détail --}}
        <div class="col-span-2 space-y-5">
            <div class="bg-white border border-blue-50 rounded-2xl p-6">
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="bg-blue-50 text-blue-400 text-xs font-semibold px-3 py-1.5 rounded-xl">{{ $memoire->filiere->nom }}</span>
                    <span class="bg-slate-50 text-slate-400 text-xs px-3 py-1.5 rounded-xl">{{ $memoire->annee }}</span>
                    <span class="bg-slate-50 text-slate-400 text-xs px-3 py-1.5 rounded-xl">{{ $memoire->langue }}</span>
                </div>
                <h1 class="text-lg font-bold text-slate-800 mb-5">{{ $memoire->titre }}</h1>

                <div class="grid grid-cols-2 gap-4 p-4 bg-[#F7F9FC] rounded-xl mb-5 text-sm">
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-widest font-medium mb-0.5">Auteur</p>
                        <p class="font-semibold text-slate-700">{{ $memoire->etudiant->user->prenom }} {{ $memoire->etudiant->user->nom }}</p>
                        <p class="text-xs text-slate-400">{{ $memoire->etudiant->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-widest font-medium mb-0.5">Encadreur</p>
                        <p class="font-semibold text-slate-700">{{ $memoire->encadreur->user->prenom }} {{ $memoire->encadreur->user->nom }}</p>
                    </div>
                </div>

                <p class="text-xs text-slate-400 uppercase tracking-widest font-medium mb-2">Résumé</p>
                <p class="text-sm text-slate-600 leading-relaxed mb-5">{{ $memoire->resume }}</p>

                <div class="flex flex-wrap gap-2 mb-5">
                    @foreach($memoire->motsCles as $mc)
                        <span class="bg-blue-50 text-blue-400 text-xs px-3 py-1.5 rounded-xl font-medium">{{ $mc->libelle }}</span>
                    @endforeach
                </div>

                <p class="text-xs text-slate-400 uppercase tracking-widest font-medium mb-3">Versions</p>
                <div class="space-y-2">
                    @foreach($memoire->versions as $v)
                    <div class="flex items-center justify-between bg-[#F7F9FC] rounded-xl px-4 py-3">
                        <div class="flex items-center gap-3">
                            <span class="h-6 w-6 rounded-lg bg-blue-100 text-blue-400 text-xs font-bold flex items-center justify-center">
                                {{ $v->numero }}
                            </span>
                            <span class="text-sm text-slate-600">{{ $v->date_maj->format('d/m/Y') }}</span>
                        </div>
                        <span class="text-xs text-slate-400">{{ $v->commentaire ?? 'Version initiale' }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="mt-5 pt-5 border-t border-blue-50">
                    <a href="{{ route('admin.validations.telecharger', $memoire) }}"
                       class="inline-flex items-center gap-2 bg-slate-50 hover:bg-slate-100 text-slate-600 px-4 py-2.5 rounded-xl text-sm font-medium transition border border-slate-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Télécharger le PDF pour lecture
                    </a>
                </div>
            </div>
        </div>

        {{-- Décision --}}
        <div class="col-span-1">
            <div class="bg-white border border-blue-50 rounded-2xl p-6 sticky top-20">
                <h3 class="font-bold text-slate-700 mb-5">Votre décision</h3>
                <form method="POST" action="{{ route('admin.validations.decider', $memoire) }}" class="space-y-4">
                    @csrf

                    <div class="space-y-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="decision" value="approuve" class="sr-only peer" id="r-approuve">
                            <div class="border-2 border-blue-100 rounded-xl p-4 peer-checked:border-emerald-400 peer-checked:bg-emerald-50 transition">
                                <div class="flex items-center gap-2">
                                    <div class="h-5 w-5 rounded-full border-2 border-blue-200 peer-checked:border-emerald-400 flex items-center justify-center">
                                        <div class="h-2 w-2 rounded-full bg-emerald-400 hidden"></div>
                                    </div>
                                    <p class="text-sm font-semibold text-slate-700">Approuver</p>
                                </div>
                                <p class="text-xs text-slate-400 mt-1 ml-7">Publie le mémoire et notifie l'étudiant</p>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="decision" value="rejete" class="sr-only peer" id="r-rejete">
                            <div class="border-2 border-blue-100 rounded-xl p-4 peer-checked:border-red-300 peer-checked:bg-red-50 transition">
                                <div class="flex items-center gap-2">
                                    <div class="h-5 w-5 rounded-full border-2 border-blue-200"></div>
                                    <p class="text-sm font-semibold text-slate-700">Rejeter</p>
                                </div>
                                <p class="text-xs text-slate-400 mt-1 ml-7">Informe l'étudiant du rejet</p>
                            </div>
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                            Commentaire <span id="req-star" class="text-red-400 hidden">*</span>
                        </label>
                        <textarea name="commentaire" rows="4"
                                  class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm
                                         text-slate-700 placeholder-blue-200 outline-none focus:border-blue-300
                                         focus:ring-4 focus:ring-blue-50 transition"
                                  placeholder="Commentaire pour l'étudiant..."></textarea>
                        @error('commentaire')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-blue-400 hover:bg-blue-500 text-white py-3 rounded-xl text-sm font-semibold
                                   transition shadow-sm shadow-blue-100">
                        Confirmer la décision
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('input[name="decision"]').forEach(r => {
        r.addEventListener('change', () => {
            document.getElementById('req-star').classList.toggle('hidden', r.value !== 'rejete');
        });
    });
</script>
@endsection
