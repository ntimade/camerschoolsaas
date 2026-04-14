@extends('layouts.app')

@section('title', 'Gestion des établissements')

@section('content')

{{-- ══ HEADER ══ --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-3 mb-1">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:linear-gradient(135deg,#6366f1,#8b5cf6);box-shadow:0 4px 14px rgba(99,102,241,.4);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1H4a1 1 0 01-1-1V10.5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900" style="letter-spacing:-.02em;">Établissements scolaires</h1>
                <p class="text-slate-500 text-sm">{{ $organizations->total() }} établissement(s) enregistré(s)</p>
            </div>
        </div>
    </div>
    <a href="{{ route('admin.organizations.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition shrink-0"
       style="background:linear-gradient(135deg,#6366f1,#8b5cf6);box-shadow:0 4px 12px rgba(99,102,241,.35);"
       onmouseover="this.style.opacity='.9'"
       onmouseout="this.style.opacity='1'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Nouvel établissement
    </a>
</div>

{{-- ══ STATS RAPIDES ══ --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
    <div class="rounded-xl p-4 flex items-center gap-3" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"
             style="background:linear-gradient(135deg,#6366f1,#8b5cf6);">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1H4a1 1 0 01-1-1V10.5z"/>
            </svg>
        </div>
        <div>
            <p class="text-xl font-extrabold text-slate-900">{{ $organizations->total() }}</p>
            <p class="text-xs text-slate-500">Total</p>
        </div>
    </div>
    <div class="rounded-xl p-4 flex items-center gap-3" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"
             style="background:linear-gradient(135deg,#10b981,#34d399);">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-xl font-extrabold text-emerald-600">{{ $organizations->getCollection()->where('is_blocked', false)->count() }}</p>
            <p class="text-xs text-slate-500">Actifs</p>
        </div>
    </div>
    <div class="rounded-xl p-4 flex items-center gap-3" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"
             style="background:linear-gradient(135deg,#ef4444,#f87171);">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
            </svg>
        </div>
        <div>
            <p class="text-xl font-extrabold text-red-600">{{ $organizations->getCollection()->where('is_blocked', true)->count() }}</p>
            <p class="text-xs text-slate-500">Bloqués</p>
        </div>
    </div>
    <div class="rounded-xl p-4 flex items-center gap-3" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"
             style="background:linear-gradient(135deg,#8b5cf6,#a78bfa);">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-xl font-extrabold text-purple-600">{{ $organizations->getCollection()->sum('users_count') }}</p>
            <p class="text-xs text-slate-500">Utilisateurs</p>
        </div>
    </div>
</div>

{{-- ══ FLASH MESSAGE ══ --}}
@if(session('status'))
<div class="mb-5 flex items-start gap-3 rounded-xl px-4 py-3.5"
     style="background:#d1fae5;border:1px solid #6ee7b7;">
    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <p class="text-sm font-semibold text-emerald-800 break-all">{{ session('status') }}</p>
</div>
@endif

{{-- ══ FILTRES ══ --}}
<form method="GET" action="{{ route('admin.organizations.index') }}"
      class="rounded-xl p-4 mb-5 flex flex-wrap gap-3 items-end"
      style="background:#fff;border:1px solid #e2e8f0;">
    {{-- Recherche --}}
    <div class="flex-1 min-w-[180px]">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Recherche</label>
        <div class="relative">
            <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"
                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nom ou code…"
                   class="w-full pl-8 pr-3 py-2 rounded-lg text-sm border focus:outline-none focus:ring-2 transition"
                   style="border-color:#e2e8f0;focus:ring-color:#6366f1;">
        </div>
    </div>
    {{-- Sous-système --}}
    <div class="min-w-[140px]">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Sous-système</label>
        <select name="subsystem" class="w-full py-2 px-3 rounded-lg text-sm border focus:outline-none" style="border-color:#e2e8f0;">
            <option value="">Tous</option>
            <option value="francophone" {{ request('subsystem') === 'francophone' ? 'selected' : '' }}>Francophone</option>
            <option value="anglophone"  {{ request('subsystem') === 'anglophone'  ? 'selected' : '' }}>Anglophone</option>
        </select>
    </div>
    {{-- Secteur --}}
    <div class="min-w-[140px]">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Secteur</label>
        <select name="sector" class="w-full py-2 px-3 rounded-lg text-sm border focus:outline-none" style="border-color:#e2e8f0;">
            <option value="">Tous</option>
            <option value="primaire"   {{ request('sector') === 'primaire'   ? 'selected' : '' }}>Primaire</option>
            <option value="secondaire" {{ request('sector') === 'secondaire' ? 'selected' : '' }}>Secondaire</option>
            <option value="les_deux"   {{ request('sector') === 'les_deux'   ? 'selected' : '' }}>Prim. + Sec.</option>
        </select>
    </div>
    {{-- Statut --}}
    <div class="min-w-[120px]">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Statut</label>
        <select name="status" class="w-full py-2 px-3 rounded-lg text-sm border focus:outline-none" style="border-color:#e2e8f0;">
            <option value="">Tous</option>
            <option value="active"  {{ request('status') === 'active'  ? 'selected' : '' }}>Actif</option>
            <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Bloqué</option>
        </select>
    </div>
    {{-- Boutons --}}
    <div class="flex gap-2">
        <button type="submit"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-semibold text-white transition"
                style="background:linear-gradient(135deg,#6366f1,#8b5cf6);"
                onmouseover="this.style.opacity='.9'"
                onmouseout="this.style.opacity='1'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            Filtrer
        </button>
        @if(request()->hasAny(['search','subsystem','sector','status']))
        <a href="{{ route('admin.organizations.index') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-semibold text-slate-600 transition"
           style="background:#f1f5f9;"
           onmouseover="this.style.background='#e2e8f0'"
           onmouseout="this.style.background='#f1f5f9'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Réinitialiser
        </a>
        @endif
    </div>
</form>

{{-- ══ TABLE DES ÉTABLISSEMENTS ══ --}}
<div class="rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e2e8f0;">

    @if($organizations->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr style="background:linear-gradient(135deg,#f8fafc,#f1f5f9);border-bottom:2px solid #e2e8f0;">
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Établissement</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Code</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Sous-syst.</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Secteur</th>
                    <th class="px-5 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Utilisateurs</th>
                    <th class="px-5 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Statut</th>
                    <th class="px-5 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($organizations as $org)
                <tr class="transition" style="border-top:1px solid #f1f5f9;"
                    onmouseover="this.style.background='#fafafa'"
                    onmouseout="this.style.background='transparent'">

                    {{-- Nom --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0"
                                 style="background:linear-gradient(135deg,#6366f1,#8b5cf6);box-shadow:0 2px 8px rgba(99,102,241,.3);">
                                {{ strtoupper(substr($org->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $org->name }}</p>
                                <p class="text-xs text-slate-400">Créé le {{ $org->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Code --}}
                    <td class="px-5 py-4">
                        <span class="font-mono text-xs px-2.5 py-1 rounded-lg font-semibold text-indigo-700"
                              style="background:#eef2ff;">{{ $org->code }}</span>
                    </td>

                    {{-- Sous-système --}}
                    <td class="px-5 py-4">
                        @if(($org->subsystem ?? 'francophone') === 'anglophone')
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full"
                              style="background:#ccfbf1;color:#0f766e;">
                            <span class="w-1.5 h-1.5 rounded-full" style="background:#14b8a6;"></span>
                            Anglophone
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full"
                              style="background:#ede9fe;color:#6d28d9;">
                            <span class="w-1.5 h-1.5 rounded-full" style="background:#8b5cf6;"></span>
                            Francophone
                        </span>
                        @endif
                    </td>

                    {{-- Secteur --}}
                    <td class="px-5 py-4">
                        <span class="text-xs text-slate-600 font-medium">
                            @if($org->sector === 'primaire')   🏫 Primaire
                            @elseif($org->sector === 'secondaire') 🏛️ Secondaire
                            @else 🏫🏛️ Prim. + Sec.
                            @endif
                        </span>
                    </td>

                    {{-- Utilisateurs --}}
                    <td class="px-5 py-4 text-center">
                        <a href="{{ route('admin.organizations.users', $org) }}"
                           class="inline-flex items-center gap-1 text-sm font-bold text-blue-600 hover:text-blue-700 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $org->users_count ?? 0 }}
                        </a>
                    </td>

                    {{-- Statut --}}
                    <td class="px-5 py-4 text-center">
                        @if($org->is_blocked)
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold"
                              style="background:#fee2e2;color:#991b1b;">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
                            Bloqué
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold"
                              style="background:#d1fae5;color:#065f46;">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Actif
                        </span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-center gap-2">
                            {{-- Gérer utilisateurs --}}
                            <a href="{{ route('admin.organizations.users', $org) }}"
                               title="Gérer les utilisateurs"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-indigo-700 transition"
                               style="background:#eef2ff;"
                               onmouseover="this.style.background='#e0e7ff'"
                               onmouseout="this.style.background='#eef2ff'">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Utilisateurs
                            </a>

                            {{-- Bloquer / Débloquer --}}
                            <form action="{{ route('admin.organizations.toggle-block', $org) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        title="{{ $org->is_blocked ? 'Débloquer' : 'Bloquer' }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                        style="{{ $org->is_blocked
                                            ? 'background:#d1fae5;color:#065f46;'
                                            : 'background:#fee2e2;color:#991b1b;' }}"
                                        onmouseover="this.style.opacity='.8'"
                                        onmouseout="this.style.opacity='1'">
                                    @if($org->is_blocked)
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                                    </svg>
                                    Débloquer
                                    @else
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    Bloquer
                                    @endif
                                </button>
                            </form>

                            {{-- Supprimer --}}
                            <form action="{{ route('admin.organizations.destroy', $org) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer « {{ addslashes($org->name) }} » ? Cette action est irréversible.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        title="Supprimer"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-red-500 transition"
                                        style="background:#fff5f5;"
                                        onmouseover="this.style.background='#fee2e2'"
                                        onmouseout="this.style.background='#fff5f5'">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($organizations->hasPages())
    <div class="px-5 py-4 flex items-center justify-between" style="border-top:1px solid #e2e8f0;background:#f8fafc;">
        <p class="text-xs text-slate-500">
            Affichage de {{ $organizations->firstItem() }} à {{ $organizations->lastItem() }}
            sur {{ $organizations->total() }} établissement(s)
        </p>
        <div class="flex items-center gap-1">
            {{-- Précédent --}}
            @if($organizations->onFirstPage())
            <span class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-300 cursor-not-allowed"
                  style="background:#f1f5f9;">← Préc.</span>
            @else
            <a href="{{ $organizations->previousPageUrl() }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 transition"
               style="background:#f1f5f9;"
               onmouseover="this.style.background='#e2e8f0'"
               onmouseout="this.style.background='#f1f5f9'">← Préc.</a>
            @endif

            {{-- Numéros de page --}}
            @foreach($organizations->getUrlRange(max(1, $organizations->currentPage()-2), min($organizations->lastPage(), $organizations->currentPage()+2)) as $page => $url)
            @if($page == $organizations->currentPage())
            <span class="px-3 py-1.5 rounded-lg text-xs font-bold text-white"
                  style="background:linear-gradient(135deg,#6366f1,#8b5cf6);">{{ $page }}</span>
            @else
            <a href="{{ $url }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 transition"
               style="background:#f1f5f9;"
               onmouseover="this.style.background='#e2e8f0'"
               onmouseout="this.style.background='#f1f5f9'">{{ $page }}</a>
            @endif
            @endforeach

            {{-- Suivant --}}
            @if($organizations->hasMorePages())
            <a href="{{ $organizations->nextPageUrl() }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 transition"
               style="background:#f1f5f9;"
               onmouseover="this.style.background='#e2e8f0'"
               onmouseout="this.style.background='#f1f5f9'">Suiv. →</a>
            @else
            <span class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-300 cursor-not-allowed"
                  style="background:#f1f5f9;">Suiv. →</span>
            @endif
        </div>
    </div>
    @endif

    @else
    {{-- État vide --}}
    <div class="py-16 text-center">
        <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center"
             style="background:linear-gradient(135deg,#f1f5f9,#e2e8f0);">
            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1H4a1 1 0 01-1-1V10.5z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
            </svg>
        </div>
        @if(request()->hasAny(['search','subsystem','sector','status']))
        <p class="text-base font-bold text-slate-600 mb-1">Aucun résultat trouvé</p>
        <p class="text-sm text-slate-400 mb-4">Essayez de modifier vos critères de recherche.</p>
        <a href="{{ route('admin.organizations.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white transition"
           style="background:linear-gradient(135deg,#6366f1,#8b5cf6);"
           onmouseover="this.style.opacity='.9'"
           onmouseout="this.style.opacity='1'">
            Réinitialiser les filtres
        </a>
        @else
        <p class="text-base font-bold text-slate-600 mb-1">Aucun établissement enregistré</p>
        <p class="text-sm text-slate-400 mb-4">Commencez par créer votre premier établissement.</p>
        <a href="{{ route('admin.organizations.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white transition"
           style="background:linear-gradient(135deg,#6366f1,#8b5cf6);"
           onmouseover="this.style.opacity='.9'"
           onmouseout="this.style.opacity='1'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Créer un établissement
        </a>
        @endif
    </div>
    @endif
</div>

@endsection
