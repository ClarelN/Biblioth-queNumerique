@extends('layouts.app')
@section('title', 'Déposer un mémoire')
@section('page-title', 'Nouveau dépôt')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800">Déposer un mémoire</h1>
        <p class="text-slate-400 text-sm mt-0.5">Remplissez toutes les informations de votre travail</p>
    </div>

    <form method="POST" action="{{ route('etudiant.memoires.store') }}"
          enctype="multipart/form-data" class="space-y-5">
        @csrf

        {{-- Section 1 --}}
        <div class="bg-white border border-blue-50 rounded-2xl p-6 space-y-5">
            <div class="flex items-center space-x-3 pb-3 border-b border-blue-50">
                <div class="h-7 w-7 bg-blue-50 rounded-lg flex items-center justify-center">
                    <span class="text-blue-400 text-xs font-bold">1</span>
                </div>
                <h2 class="font-semibold text-slate-700 text-sm">Informations générales</h2>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Titre *</label>
                <input type="text" name="titre" value="{{ old('titre') }}" required
                       class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700
                              placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition
                              @error('titre') border-red-200 @enderror"
                       placeholder="Titre complet de votre mémoire">
                @error('titre')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Résumé * <span class="normal-case font-normal text-slate-300">(min. 100 caractères)</span></label>
                <textarea name="resume" rows="5" required
                          class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700
                                 placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition
                                 @error('resume') border-red-200 @enderror"
                          placeholder="Résumé de votre travail de recherche...">{{ old('resume') }}</textarea>
                @error('resume')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Année *</label>
                    <input type="number" name="annee" value="{{ old('annee', date('Y')) }}"
                           min="2000" max="{{ date('Y') }}" required
                           class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700
                                  outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition">
                    @error('annee')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Langue *</label>
                    <select name="langue"
                            class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-600
                                   outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition">
                        <option value="Français" {{ old('langue','Français') === 'Français' ? 'selected' : '' }}>Français</option>
                        <option value="Anglais"  {{ old('langue') === 'Anglais'  ? 'selected' : '' }}>Anglais</option>
                        <option value="Arabe"    {{ old('langue') === 'Arabe'    ? 'selected' : '' }}>Arabe</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Filière *</label>
                    <select name="filiere_id" required
                            class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-600
                                   outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition
                                   @error('filiere_id') border-red-200 @enderror">
                        <option value="">Sélectionner...</option>
                        @foreach($filieres as $f)
                            <option value="{{ $f->id }}" {{ old('filiere_id') == $f->id ? 'selected' : '' }}>
                                {{ $f->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('filiere_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Encadreur *</label>
                    <select name="enseignant_id" required
                            class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-600
                                   outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition
                                   @error('enseignant_id') border-red-200 @enderror">
                        <option value="">Sélectionner...</option>
                        @foreach($enseignants as $e)
                            <option value="{{ $e['id'] }}" {{ old('enseignant_id') == $e['id'] ? 'selected' : '' }}>
                                {{ $e['nom'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('enseignant_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Visibilité *</label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach([
                        ['val'=>'public',    'label'=>'Public',    'desc'=>'Visible par tous'],
                        ['val'=>'restreint', 'label'=>'Restreint', 'desc'=>'Connectés uniquement'],
                        ['val'=>'prive',     'label'=>'Privé',     'desc'=>'Moi et l\'admin'],
                    ] as $vis)
                    <label class="cursor-pointer">
                        <input type="radio" name="visibilite" value="{{ $vis['val'] }}"
                               {{ old('visibilite','public') === $vis['val'] ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="border-2 border-blue-100 rounded-xl p-3 text-center
                                    peer-checked:border-blue-400 peer-checked:bg-blue-50 transition">
                            <p class="text-xs font-semibold text-slate-600">{{ $vis['label'] }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $vis['desc'] }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Section 2 --}}
        <div class="bg-white border border-blue-50 rounded-2xl p-6 space-y-5">
            <div class="flex items-center space-x-3 pb-3 border-b border-blue-50">
                <div class="h-7 w-7 bg-blue-50 rounded-lg flex items-center justify-center">
                    <span class="text-blue-400 text-xs font-bold">2</span>
                </div>
                <h2 class="font-semibold text-slate-700 text-sm">Mots-clés et fichier</h2>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                    Mots-clés * <span class="normal-case font-normal text-slate-300">(2 à 10 — appuyez sur Entrée ou virgule)</span>
                </label>
                <input type="text" id="tag-input"
                       class="w-full bg-[#F7F9FC] border border-blue-100 rounded-xl px-4 py-3 text-sm text-slate-700
                              placeholder-blue-200 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-50 transition"
                       placeholder="intelligence artificielle, machine learning...">
                <div id="tags-wrap" class="flex flex-wrap gap-2 mt-3"></div>
                <div id="tags-inputs"></div>
                @error('mots_cles')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                    Fichier PDF * <span class="normal-case font-normal text-slate-300">(max 20 MB)</span>
                </label>
                <label class="flex flex-col items-center justify-center w-full border-2 border-dashed border-blue-100
                              rounded-xl py-8 cursor-pointer hover:border-blue-300 hover:bg-blue-50/30 transition"
                       id="drop-zone">
                    <svg class="h-8 w-8 text-blue-200 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-sm text-slate-500 font-medium" id="file-name">Cliquez pour sélectionner un PDF</p>
                    <p class="text-xs text-slate-300 mt-1">ou glissez-déposez ici</p>
                    <input type="file" name="fichier_pdf" accept=".pdf" required class="hidden"
                           onchange="document.getElementById('file-name').textContent = this.files[0]?.name || 'Cliquez pour sélectionner un PDF'">
                </label>
                @error('fichier_pdf')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex justify-end space-x-3">
            <a href="{{ route('etudiant.memoires.index') }}"
               class="px-5 py-2.5 border border-blue-100 rounded-xl text-sm text-slate-500 hover:bg-blue-50 transition font-medium">
                Annuler
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-blue-400 hover:bg-blue-500 text-white rounded-xl text-sm font-semibold
                           transition shadow-sm shadow-blue-100">
                Déposer le mémoire
            </button>
        </div>
    </form>
</div>

<script>
    const tagInput  = document.getElementById('tag-input');
    const tagsWrap  = document.getElementById('tags-wrap');
    const tagsInps  = document.getElementById('tags-inputs');
    let tags = [];

    tagInput.addEventListener('keydown', e => {
        if ((e.key === ',' || e.key === 'Enter') && tagInput.value.trim()) {
            e.preventDefault();
            const v = tagInput.value.trim().replace(',','');
            if (v && !tags.includes(v) && tags.length < 10) {
                tags.push(v);
                render();
            }
            tagInput.value = '';
        }
    });

    function render() {
        tagsWrap.innerHTML = '';
        tagsInps.innerHTML = '';
        tags.forEach((t, i) => {
            const span = document.createElement('span');
            span.className = 'inline-flex items-center gap-1.5 bg-blue-50 text-blue-500 text-xs font-medium px-3 py-1.5 rounded-xl';
            span.innerHTML = `${t}<button type="button" onclick="removeTag(${i})"
                class="text-blue-300 hover:text-red-400 transition font-bold leading-none">×</button>`;
            tagsWrap.appendChild(span);
            const inp = document.createElement('input');
            inp.type = 'hidden'; inp.name = 'mots_cles[]'; inp.value = t;
            tagsInps.appendChild(inp);
        });
    }

    function removeTag(i) { tags.splice(i,1); render(); }
</script>
@endsection
