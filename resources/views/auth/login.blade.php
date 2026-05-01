@extends('layouts.auth')
@section('title', 'Connexion')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-slate-800">Bon retour</h2>
    <p class="text-slate-400 text-sm mt-1">Connectez-vous à votre espace</p>
</div>

<form method="POST" action="{{ route('login.post') }}" class="space-y-4">
    @csrf

    <div>
        <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-widest">
            Adresse email
        </label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus
               class="w-full bg-white border border-blue-100 rounded-2xl px-4 py-3.5 text-sm
                      text-slate-700 placeholder-blue-200 outline-none
                      focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition
                      @error('email') border-red-200 bg-red-50 @enderror"
               placeholder="vous@exemple.com">
        @error('email')
            <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-widest">
            Mot de passe
        </label>
        <input type="password" name="password" required
               class="w-full bg-white border border-blue-100 rounded-2xl px-4 py-3.5 text-sm
                      text-slate-700 placeholder-blue-200 outline-none
                      focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition"
               placeholder="••••••••">
    </div>

    <div class="flex items-center justify-between py-1">
        <label class="flex items-center space-x-2.5 cursor-pointer">
            <div class="relative">
                <input type="checkbox" name="remember" class="sr-only peer">
                <div class="h-5 w-5 rounded-md border-2 border-blue-100 peer-checked:border-blue-400
                            peer-checked:bg-blue-400 transition flex items-center justify-center">
                    <svg class="h-3 w-3 text-white opacity-0 peer-checked:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <span class="text-sm text-slate-400">Se souvenir de moi</span>
        </label>
    </div>

    <button type="submit"
            class="w-full bg-blue-400 hover:bg-blue-500 active:bg-blue-600
                   text-white font-semibold py-3.5 rounded-2xl transition-all text-sm
                   shadow-lg shadow-blue-100 mt-2">
        Se connecter
    </button>
</form>

<p class="text-center text-xs text-blue-200 mt-8">
    Bibliothèque Numérique Institutionnelle
</p>
@endsection
