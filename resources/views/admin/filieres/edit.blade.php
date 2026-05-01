@extends('layouts.app')
@section('title', 'Modifier la filière')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Modifier la filière</h1>

    <div class="bg-white rounded-2xl shadow p-8">
        <form method="POST" action="{{ route('admin.filieres.update', $filiere) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                <input type="text" name="nom" value="{{ old('nom', $filiere->nom) }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $filiere->description) }}</textarea>
            </div>
            <div class="flex justify-end space-x-3 pt-2">
                <a href="{{ route('admin.filieres') }}"
                   class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition">
                    Annuler
                </a>
                <button type="submit"
                        class="px-6 py-2.5 bg-blue-700 text-white rounded-lg text-sm font-medium hover:bg-blue-800 transition">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
