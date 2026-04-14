@extends('layouts.app')
@section('title', 'Dashboard Super Admin')

@section('content')

{{-- ══ WELCOME BANNER ══ --}}
<div class="relative rounded-2xl overflow-hidden mb-8 p-6 sm:p-8"
     style="background:linear-gradient(135deg,#1a1647 0%,#16134a 45%,#251f72 100%);">
    {{-- grid overlay --}}
    <div class="absolute inset-0 pointer-events-none"
         style="background-image:linear-gradient(rgba(255,255,255,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.04) 1px,transparent 1px);background-size:32px 32px;"></div>
    {{-- blobs --}}
    <div class="absolute -top-10 -right-10 w-56 h-56 rounded-full pointer-events-none"
         style="background:rgba(99,102,241,.25);filter:blur(60px);"></div>
    <div class="absolute bottom-0 left-20 w-40 h-40 rounded-full pointer-events-none"
         style="background:rgba(139,92,246,.2);filter:blur(50px);"></div>

    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0"
             style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.15);">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <div class="flex-1">
            <p class="text-indigo-300 text-xs font-semibold uppercase tracking-widest mb-1">Tableau de bord</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white" style="letter-spacing:-.02em;">
                Bonjour, Super Admin 👋
            </h1>
            <p class="text-indigo-200/70 text-sm mt-1">Vue d'ensemble de la plateforme School SaaS</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.organizations.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white transition"
               style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);"
               onmouseover="this.style.background='rgba(255,255,255,.25)'"
               onmouseout="this.style.background='rgba(255,255,255,.15)'">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Ajouter
            </a>
        </div>
    </div>
</div>

{{-- ══ KPI CARDS ROW 1 ══ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    {{-- Total --}}
    <div class="stat-card rounded-2xl p-5" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                 style="background:linear-gradient(135deg,#6366f1,#8b5cf6);box-shadow:0 4px 12px rgba(99,102,241,.3);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1H4a1 1 0 01-1-1V10.5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
                </svg>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded-full" style="background:#ede9fe;color:#7c3aed;">Total</span>
        </div>
        <p class="text-3xl font-extrabold text-slate-900 mb-0.5">{{ $stats['total_organizations'] }}</p>
        <p class="text-xs text-slate-500 font-medium">Établissements inscrits</p>
    </div>

    {{-- Actifs --}}
    <div class="stat-card rounded-2xl p-5" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                 style="background:linear-gradient(135deg,#10b981,#34d399);box-shadow:0 4px 12px rgba(16,185,129,.3);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded-full" style="background:#d1fae5;color:#065f46;">Actif</span>
        </div>
        <p class="text-3xl font-extrabold text-emerald-600 mb-0.5">{{ $stats['active_organizations'] }}</p>
        <p class="text-xs text-slate-500 font-medium">Établissements actifs</p>
    </div>

    {{-- Bloqués --}}
    <div class="stat-card rounded-2xl p-5" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                 style="background:linear-gradient(135deg,#ef4444,#f87171);box-shadow:0 4px 12px rgba(239,68,68,.3);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded-full" style="background:#fee2e2;color:#991b1b;">Bloqué</span>
        </div>
        <p class="text-3xl font-extrabold text-red-600 mb-0.5">{{ $stats['blocked_organizations'] }}</p>
        <p class="text-xs text-slate-500 font-medium">Établissements bloqués</p>
    </div>

    {{-- Demandes --}}
    <div class="stat-card rounded-2xl p-5" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                 style="background:linear-gradient(135deg,#f59e0b,#fbbf24);box-shadow:0 4px 12px rgba(245,158,11,.3);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            @if($stats['pending_requests'] > 0)
            <span class="text-xs font-bold px-2 py-0.5 rounded-full animate-pulse" style="background:#fef3c7;color:#92400e;">
                {{ $stats['pending_requests'] }} nouveau{{ $stats['pending_requests'] > 1 ? 'x' : '' }}
            </span>
            @else
            <span class="text-xs font-semibold px-2 py-0.5 rounded-full" style="background:#fef3c7;color:#92400e;">En attente</span>
            @endif
        </div>
        <p class="text-3xl font-extrabold text-amber-600 mb-0.5">{{ $stats['pending_requests'] }}</p>
        <p class="text-xs text-slate-500 font-medium">Demandes à valider</p>
    </div>
</div>

{{-- ══ KPI ROW 2 ══ --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">

    <div class="stat-card rounded-2xl p-5" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                 style="background:linear-gradient(135deg,#3b82f6,#60a5fa);box-shadow:0 4px 12px rgba(59,130,246,.3);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-blue-600">{{ $stats['total_users'] }}</p>
                <p class="text-xs text-slate-500 font-medium">Comptes utilisateurs</p>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-5" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                 style="background:linear-gradient(135deg,#8b5cf6,#a78bfa);box-shadow:0 4px 12px rgba(139,92,246,.3);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-purple-600">{{ $stats['francophone_count'] }}</p>
                <p class="text-xs text-slate-500 font-medium">Établ. francophones</p>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-5" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                 style="background:linear-gradient(135deg,#14b8a6,#2dd4bf);box-shadow:0 4px 12px rgba(20,184,166,.3);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-teal-600">{{ $stats['anglophone_count'] }}</p>
                <p class="text-xs text-slate-500 font-medium">Établ. anglophones</p>
            </div>
        </div>
    </div>
</div>

{{-- ══ ACTIONS RAPIDES + DEMANDES ══ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Actions rapides --}}
    <div class="rounded-2xl p-5" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="flex items-center gap-2 mb-4">
            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            <h2 class="text-sm font-bold text-slate-800">Actions rapides</h2>
        </div>
        <div class="space-y-2">

            <a href="{{ route('admin.organizations.create') }}"
               class="flex items-center gap-3 p-3 rounded-xl transition group"
               style="border:1px solid transparent;"
               onmouseover="this.style.background='#eef2ff';this.style.borderColor='#c7d2fe'"
               onmouseout="this.style.background='transparent';this.style.borderColor='transparent'">
                <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                      style="background:linear-gradient(135deg,#6366f1,#8b5cf6);">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-slate-800">Ajouter un établissement</p>
                    <p class="text-xs text-slate-400">Créer un nouvel établissement</p>
                </div>
            </a>

            <a href="{{ route('admin.organizations.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl transition"
               style="border:1px solid transparent;"
               onmouseover="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'"
               onmouseout="this.style.background='transparent';this.style.borderColor='transparent'">
                <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                      style="background:linear-gradient(135deg,#64748b,#94a3b8);">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-slate-800">Gérer les établissements</p>
                    <p class="text-xs text-slate-400">{{ $stats['total_organizations'] }} au total</p>
                </div>
            </a>

            <a href="{{ route('admin.organization-requests.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl transition"
               style="border:1px solid transparent;"
               onmouseover="this.style.background='#fffbeb';this.style.borderColor='#fde68a'"
               onmouseout="this.style.background='transparent';this.style.borderColor='transparent'">
                <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                      style="background:linear-gradient(135deg,#f59e0b,#fbbf24);">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </span>
                <div class="flex-1 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Valider les demandes</p>
                        <p class="text-xs text-slate-400">Demandes d'inscription</p>
                    </div>
                    @if($stats['pending_requests'] > 0)
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white"
                          style="background:#f59e0b;">{{ $stats['pending_requests'] }}</span>
                    @endif
                </div>
            </a>
        </div>
    </div>

    {{-- Demandes récentes --}}
    <div class="lg:col-span-2 rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e2e8f0;">
        <div class="px-5 py-4 flex items-center justify-between" style="border-bottom:1px solid #f1f5f9;">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h2 class="text-sm font-bold text-slate-800">Demandes en attente</h2>
                @if($pendingRequests->count() > 0)
                <span class="px-2 py-0.5 rounded-full text-xs font-bold" style="background:#fef3c7;color:#92400e;">{{ $pendingRequests->count() }}</span>
                @endif
            </div>
            <a href="{{ route('admin.organization-requests.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 transition">
                Voir tout →
            </a>
        </div>

        @if($pendingRequests->count() > 0)
        <div>
            @foreach($pendingRequests as $req)
            <div class="px-5 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/50 transition"
                 style="border-top:1px solid #f8fafc;">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold text-white flex-shrink-0"
                         style="background:linear-gradient(135deg,#f59e0b,#fbbf24);">
                        {{ strtoupper(substr($req->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $req->name }}</p>
                        <p class="text-xs text-slate-400">
                            <span class="font-mono">{{ $req->requested_code }}</span>
                            &middot; {{ ucfirst($req->subsystem) }}
                            &middot; {{ $req->created_at->format('d/m/Y') }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <form action="{{ route('admin.organization-requests.approve', $req) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-semibold text-emerald-700 transition"
                                style="background:#d1fae5;"
                                onmouseover="this.style.background='#a7f3d0'"
                                onmouseout="this.style.background='#d1fae5'">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Approuver
                        </button>
                    </form>
                    <a href="{{ route('admin.organization-requests.index') }}"
                       class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition"
                       style="background:#f1f5f9;"
                       onmouseover="this.style.background='#e2e8f0'"
                       onmouseout="this.style.background='#f1f5f9'">
                        Détails
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="px-5 py-12 text-center">
            <div class="w-12 h-12 rounded-2xl mx-auto mb-3 flex items-center justify-center" style="background:#f1f5f9;">
                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-sm font-semibold text-slate-600">Aucune demande en attente</p>
            <p class="text-xs text-slate-400 mt-1">Toutes les demandes ont été traitées</p>
        </div>
        @endif
    </div>
</div>

{{-- ══ DERNIERS ÉTABLISSEMENTS ══ --}}
<div class="rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e2e8f0;">
    <div class="px-5 py-4 flex items-center justify-between" style="border-bottom:2px solid #f1f5f9;">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h2 class="text-sm font-bold text-slate-800">Derniers établissements inscrits</h2>
        </div>
        <a href="{{ route('admin.organizations.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 transition">
            Voir tout →
        </a>
    </div>
    @if($recentOrganizations->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Établissement</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Code</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Sous-syst.</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Secteur</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Statut</th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrganizations as $org)
                <tr class="hover:bg-slate-50/40 transition" style="border-top:1px solid #f1f5f9;">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold text-white flex-shrink-0"
                                 style="background:linear-gradient(135deg,#6366f1,#8b5cf6);">
                                {{ strtoupper(substr($org->name,0,2)) }}
                            </div>
                            <span class="text-sm font-semibold text-slate-900">{{ $org->name }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="font-mono text-xs px-2 py-1 rounded-lg text-slate-600" style="background:#f1f5f9;">{{ $org->code }}</span>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                            {{ ($org->subsystem ?? 'francophone') === 'anglophone' ? 'bg-teal-100 text-teal-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ ucfirst($org->subsystem ?? 'francophone') }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-600">
                        {{ $org->sector === 'les_deux' ? 'Prim. + Sec.' : ucfirst($org->sector) }}
                    </td>
                    <td class="px-5 py-3.5">
                        @if($org->is_blocked)
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold" style="background:#fee2e2;color:#991b1b;">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Bloqué
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold" style="background:#d1fae5;color:#065f46;">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Actif
                        </span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <a href="{{ route('admin.organizations.users', $org) }}"
                           class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700 transition">
                            Gérer
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="px-5 py-10 text-center">
        <p class="text-sm text-slate-400">Aucun établissement enregistré.</p>
    </div>
    @endif
</div>

@endsection
