@extends('layouts.app')
@section('title', 'Gestion des filières')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Filières</h1>
    <a href="{{ route('admin.filieres.create') }}"
       class="bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-800 transition">
        + Nouvelle filière
    </a>
</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Nom</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Description</th>
                <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 uppercase">Mémoires</th>
                <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 uppercase">Étudiants</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($filieres as $filiere)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $filiere->nom }}</td>
                    <td class="px-6 py-4 text-gray-500">
                        {{ Str::limit($filiere->description, 80) ?? '—' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full font-medium">
                            {{ $filiere->memoires_count }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">
                            {{ $filiere->etudiants_count }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.filieres.edit', $filiere) }}"
                           class="text-blue-600 hover:underline text-xs font-medium">
                            Modifier
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                        Aucune filière créée.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $filieres->links() }}</div>
@endsection
