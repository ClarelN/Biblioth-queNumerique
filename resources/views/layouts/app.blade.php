<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BibNum') — Bibliothèque Numérique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'DM Sans', sans-serif; -webkit-font-smoothing: antialiased; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #BFDBFE; border-radius: 8px; }

        #sidebar {
            transition: width 0.25s cubic-bezier(0.4,0,0.2,1);
            width: 240px;
        }
        #sidebar.collapsed { width: 68px; }

        .nav-label {
            transition: opacity 0.15s ease;
            opacity: 1;
            white-space: nowrap;
            overflow: hidden;
        }
        #sidebar.collapsed .nav-label {
            opacity: 0;
            width: 0;
            pointer-events: none;
        }
        .section-label {
            transition: opacity 0.15s ease, max-height 0.2s ease;
            max-height: 40px;
            overflow: hidden;
        }
        #sidebar.collapsed .section-label {
            opacity: 0;
            max-height: 0;
            margin: 0;
            padding: 0;
        }
        .logo-text {
            transition: opacity 0.15s ease;
            overflow: hidden;
        }
        #sidebar.collapsed .logo-text {
            opacity: 0;
            width: 0;
        }

        #collapse-btn {
            transition: transform 0.25s ease;
        }
        #sidebar.collapsed #collapse-btn {
            transform: rotate(180deg);
        }

        #main-content {
            transition: margin-left 0.25s cubic-bezier(0.4,0,0.2,1);
            margin-left: 240px;
        }
        #main-content.sidebar-collapsed {
            margin-left: 68px;
        }

        #overlay { transition: opacity 0.25s ease; }

        .stat-card {
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 20px rgba(59,130,246,0.07);
        }
        .nav-item {
            transition: background 0.15s ease, color 0.15s ease;
        }
    </style>
</head>
<body class="bg-[#F7F9FC]">

{{-- OVERLAY MOBILE --}}
<div id="overlay"
     onclick="closeMobileSidebar()"
     class="fixed inset-0 z-40 bg-slate-900/30 backdrop-blur-sm opacity-0 pointer-events-none lg:hidden">
</div>

{{-- ════════════════════════════════
     SIDEBAR
════════════════════════════════ --}}
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-50 bg-white border-r border-blue-50
              flex flex-col -translate-x-full lg:translate-x-0 overflow-hidden">

    {{-- Logo --}}
    <div class="flex items-center justify-between h-16 px-4 border-b border-blue-50 flex-shrink-0">
        <div class="flex items-center space-x-2.5 min-w-0">
            <div class="h-8 w-8 rounded-xl bg-blue-400 flex items-center justify-center flex-shrink-0 shadow-sm shadow-blue-100">
                <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13
                             C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13
                             C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13
                             C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div class="logo-text">
                <p class="text-slate-800 font-semibold text-sm leading-tight">BibNum</p>
                <p class="text-blue-300 text-xs">Archives académiques</p>
            </div>
        </div>
        <button id="collapse-btn"
                onclick="toggleCollapse()"
                class="hidden lg:flex h-7 w-7 rounded-lg items-center justify-center
                       text-slate-300 hover:text-blue-400 hover:bg-blue-50 transition flex-shrink-0 ml-1">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto overflow-x-hidden px-3 py-4 space-y-5">

        @auth
        @php $role = auth()->user()->role; @endphp

        {{-- Général --}}
        <div>
            <p class="section-label text-[10px] font-semibold text-slate-300 uppercase tracking-widest px-2 mb-1.5">
                Général
            </p>
            @php $searchActive = request()->routeIs('search.*'); @endphp
            <a href="{{ route('search.index') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group
                      {{ $searchActive ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $searchActive ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Rechercher</span>
            </a>
        </div>

        {{-- ── ADMIN ───────────────────────────────────── --}}
        @if($role === 'administrateur')
        @php $pending = \App\Models\Memoire::where('statut','en_attente')->count(); @endphp
        <div>
            <p class="section-label text-[10px] font-semibold text-slate-300 uppercase tracking-widest px-2 mb-1.5">
                Administration
            </p>

            @php $a1 = request()->routeIs('admin.dashboard'); @endphp
            <a href="{{ route('admin.dashboard') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group mb-0.5
                      {{ $a1 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $a1 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Dashboard</span>
            </a>

            @php $a2 = request()->routeIs('admin.validations.*'); @endphp
            <a href="{{ route('admin.validations.index') }}"
               class="nav-item flex items-center justify-between px-2 py-2 rounded-xl group mb-0.5
                      {{ $a2 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="flex items-center">
                    <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                                {{ $a2 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="nav-label ml-2.5 text-sm font-medium">Validations</span>
                </div>
                @if($pending > 0)
                <span class="nav-label bg-blue-100 text-blue-500 text-xs font-bold px-2 py-0.5 rounded-full flex-shrink-0">
                    {{ $pending }}
                </span>
                @endif
            </a>

            @php $a3 = request()->routeIs('admin.validations.historique'); @endphp
            <a href="{{ route('admin.validations.historique') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group mb-0.5
                      {{ $a3 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $a3 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Historique</span>
            </a>

            @php $a4 = request()->routeIs('admin.filieres*'); @endphp
            <a href="{{ route('admin.filieres') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group mb-0.5
                      {{ $a4 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $a4 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Filières</span>
            </a>

            @php $a5 = request()->routeIs('admin.utilisateurs*'); @endphp
            <a href="{{ route('admin.utilisateurs') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group mb-0.5
                      {{ $a5 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $a5 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Utilisateurs</span>
            </a>
        </div>
        @endif

        {{-- ── ÉTUDIANT ────────────────────────────────── --}}
        @if($role === 'etudiant')
        <div>
            <p class="section-label text-[10px] font-semibold text-slate-300 uppercase tracking-widest px-2 mb-1.5">
                Mon espace
            </p>

            @php $e1 = request()->routeIs('etudiant.dashboard'); @endphp
            <a href="{{ route('etudiant.dashboard') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group mb-0.5
                      {{ $e1 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $e1 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Dashboard</span>
            </a>

            @php $e2 = request()->routeIs('etudiant.memoires.index'); @endphp
            <a href="{{ route('etudiant.memoires.index') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group mb-0.5
                      {{ $e2 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $e2 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Mes mémoires</span>
            </a>

            @php $e3 = request()->routeIs('etudiant.memoires.create'); @endphp
            <a href="{{ route('etudiant.memoires.create') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group mb-0.5
                      {{ $e3 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $e3 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Nouveau dépôt</span>
            </a>
        </div>
        @endif

        {{-- ── ENSEIGNANT ──────────────────────────────── --}}
        @if($role === 'enseignant')
        <div>
            <p class="section-label text-[10px] font-semibold text-slate-300 uppercase tracking-widest px-2 mb-1.5">
                Mon espace
            </p>

            @php $n1 = request()->routeIs('enseignant.dashboard'); @endphp
            <a href="{{ route('enseignant.dashboard') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group mb-0.5
                      {{ $n1 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $n1 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Dashboard</span>
            </a>

            @php $n2 = request()->routeIs('enseignant.encadres'); @endphp
            <a href="{{ route('enseignant.encadres') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group mb-0.5
                      {{ $n2 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $n2 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Encadrements</span>
            </a>

            @php $n3 = request()->routeIs('enseignant.jury'); @endphp
            <a href="{{ route('enseignant.jury') }}"
               class="nav-item flex items-center px-2 py-2 rounded-xl group mb-0.5
                      {{ $n3 ? 'bg-blue-50 text-blue-500' : 'text-slate-400 hover:bg-blue-50 hover:text-blue-500' }}">
                <div class="h-8 w-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $n3 ? 'bg-blue-100' : 'bg-slate-50 group-hover:bg-blue-100' }} transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                    </svg>
                </div>
                <span class="nav-label ml-2.5 text-sm font-medium">Mes jurys</span>
            </a>
        </div>
        @endif

        @endauth
    </nav>

    {{-- User card --}}
    @auth
    <div class="flex-shrink-0 border-t border-blue-50 p-3">
        <div class="flex items-center px-1 py-1.5 rounded-xl">
            <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-300 to-blue-500
                        flex items-center justify-center flex-shrink-0 shadow-sm">
                <span class="text-white text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()->prenom,0,1)) }}{{ strtoupper(substr(auth()->user()->nom,0,1)) }}
                </span>
            </div>
            <div class="nav-label ml-2.5 flex-1 min-w-0">
                <p class="text-slate-700 text-xs font-semibold truncate">
                    {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
                </p>
                <p class="text-blue-300 text-xs capitalize">{{ auth()->user()->role }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="nav-label flex-shrink-0 ml-1">
                @csrf
                <button type="submit" title="Déconnexion"
                        class="p-1.5 text-slate-300 hover:text-red-400 hover:bg-red-50 rounded-lg transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
    @endauth
</aside>

{{-- ════════════════════════════════
     MAIN CONTENT
════════════════════════════════ --}}
<div id="main-content" class="flex flex-col min-h-screen">

    {{-- TOPBAR --}}
    <header class="h-16 bg-white border-b border-blue-50 flex items-center justify-between px-6 sticky top-0 z-30">
        <div class="flex items-center space-x-4">
            <button onclick="openMobileSidebar()"
                    class="lg:hidden p-2 rounded-xl text-slate-400 hover:bg-blue-50 hover:text-blue-400 transition">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div class="hidden md:flex items-center space-x-2 text-sm">
                <span class="text-slate-300 text-xs">Pages</span>
                <span class="text-slate-200 text-xs">/</span>
                <span class="text-slate-600 font-semibold text-sm">@yield('page-title', 'Accueil')</span>
            </div>
        </div>

        <div class="flex items-center space-x-2">
            <form method="GET" action="{{ route('search.index') }}"
                  class="hidden md:flex items-center bg-[#F7F9FC] border border-blue-100 rounded-2xl px-4 py-2.5 space-x-2 w-60">
                <svg class="h-4 w-4 text-blue-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="q" placeholder="Rechercher un mémoire..."
                       class="bg-transparent text-sm text-slate-600 placeholder-blue-200 outline-none w-full">
            </form>

            @auth
            <button class="relative p-2.5 rounded-xl text-slate-400 hover:bg-blue-50 hover:text-blue-400 transition">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if(auth()->user()->unreadNotifications->count() > 0)
                    <span class="absolute top-2 right-2 h-2 w-2 bg-blue-400 rounded-full ring-2 ring-white"></span>
                @endif
            </button>

            <div class="flex items-center space-x-2.5 pl-3 border-l border-blue-50 ml-1">
                <div class="text-right hidden md:block">
                    <p class="text-xs font-semibold text-slate-700 leading-tight">
                        {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
                    </p>
                    <p class="text-xs text-blue-300 capitalize">{{ auth()->user()->role }}</p>
                </div>
                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-blue-300 to-blue-500
                            flex items-center justify-center shadow-sm cursor-pointer">
                    <span class="text-white text-xs font-bold">
                        {{ strtoupper(substr(auth()->user()->prenom,0,1)) }}
                    </span>
                </div>
            </div>
            @endauth
        </div>
    </header>

    {{-- FLASH MESSAGES --}}
    @if(session('success') || $errors->any())
    <div class="px-6 pt-5 space-y-2">
        @if(session('success'))
        <div class="flex items-center space-x-3 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl px-5 py-3.5">
            <svg class="h-5 w-5 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
        @endif
        @if($errors->any())
        <div class="flex items-start space-x-3 bg-red-50 border border-red-100 text-red-600 rounded-2xl px-5 py-3.5">
            <svg class="h-5 w-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <ul class="text-sm space-y-0.5">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
    @endif

    {{-- CONTENU --}}
    <main class="flex-1 px-6 py-6">
        @yield('content')
    </main>

    <footer class="px-6 py-4 text-xs text-slate-300 text-center border-t border-blue-50">
        © {{ date('Y') }} Bibliothèque Numérique Institutionnelle
    </footer>
</div>

<script>
    const sidebar     = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    const overlay     = document.getElementById('overlay');
    let collapsed = localStorage.getItem('sibCollapsed') === 'true';

    if (collapsed) {
        sidebar.classList.add('collapsed');
        mainContent.classList.add('sidebar-collapsed');
    }

    function toggleCollapse() {
        collapsed = !collapsed;
        sidebar.classList.toggle('collapsed', collapsed);
        mainContent.classList.toggle('sidebar-collapsed', collapsed);
        localStorage.setItem('sibCollapsed', collapsed);
    }

    function openMobileSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('opacity-0', 'pointer-events-none');
        overlay.classList.add('opacity-100');
    }

    function closeMobileSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('opacity-0', 'pointer-events-none');
        overlay.classList.remove('opacity-100');
    }
</script>
</body>
</html>
