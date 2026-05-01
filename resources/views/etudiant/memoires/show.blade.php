@extends('layouts.app')
@section('title', $memoire->titre)

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('etudiant.memoires.index') }}"
       class="text-sm text-blue-600 hover:underline mb-4 inline-block">
        ← Mes mémoires
    </a>

    <div class="bg-white rounded-2xl shadow p-8 mb-6">
        <div class="flex items-center space-x-2 mb-3">
            <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-medium">
                {{ $memoire->filiere->nom }}
            </span>
            <span class="text-gray-400 text-xs">{{ $memoire->annee }}</span>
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
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-5">{{ $memoire->titre }}</h1>

        <div class="bg-gray-50 rounded-xl p-5 mb-5">
            <h2 class="font-semibold text-gray-800 mb-2">Résumé</h2>
            <p class="text-gray-600 text-sm leading-relaxed">{{ $memoire->resume }}</p>
        </div>

        <div class="flex flex-wrap gap-2 mb-5">
            @foreach($memoire->motsCles as $mc)
                <span class="bg-blue-50 text-blue-700 text-xs px-3 py-1 rounded-full">
                    {{ $mc->libelle }}
                </span>
            @endforeach
        </div>

        {{-- Décision --}}
        @if($memoire->validation)
            <div class="border rounded-xl p-4 mb-5
                {{ $memoire->validation->decision === 'approuve'
                    ? 'border-green-200 bg-green-50'
                    : 'border-red-200 bg-red-50' }}">
                <p class="font-semibold text-sm
                    {{ $memoire->validation->decision === 'approuve'
                        ? 'text-green-700' : 'text-red-700' }}">
                    {{ $memoire->validation->decision === 'approuve' ? '✅ Approuvé' : '❌ Rejeté' }}
                    le {{ $memoire->validation->date_decision->format('d/m/Y') }}
                </p>
                @if($memoire->validation->commentaire)
                    <p class="text-sm text-gray-600 mt-1">{{ $memoire->validation->commentaire }}</p>
                @endif
            </div>
        @endif

        {{-- Historique versions --}}
        <div class="mb-5">
            <h2 class="font-semibold text-gray-800 mb-3">Historique des versions</h2>
            @foreach($memoire->versions as $v)
                <div class="flex justify-between bg-gray-50 rounded-lg px-4 py-3 mb-2 text-sm">
                    <span class="font-medium text-gray-700">
                        Version {{ $v->numero }} — {{ $v->date_maj->format('d/m/Y') }}
                    </span>
                    <span class="text-gray-500 text-xs">{{ $v->commentaire ?? 'Version initiale' }}</span>
                </div>
            @endforeach
        </div>

        {{-- Déposer une nouvelle version si rejeté --}}
        @if(in_array($memoire->statut, ['rejete', 'en_attente']))
            <div class="border-t pt-6">
                <h3 class="font-bold text-gray-800 mb-3">Déposer une nouvelle version</h3>
                <form method="POST"
                      action="{{ route('etudiant.memoires.update', $memoire) }}"
                      enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Commentaire des modifications *
                        </label>
                        <textarea name="commentaire" rows="2" required
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Décrivez vos corrections..."></textarea>
                        @error('commentaire') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nouveau fichier PDF *
                        </label>
                        <input type="file" name="fichier_pdf" accept=".pdf" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm">
                        @error('fichier_pdf') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit"
                            class="bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-blue-800 transition">
                        Soumettre la correction
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
