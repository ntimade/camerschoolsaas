@extends('layouts.app')
@section('title', 'Niveaux')
@section('page-title', 'Niveaux d\'enseignement')

@section('content')

{{-- ══ HEADER ══ --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-2xl flex items-center justify-center flex-shrink-0"
             style="background:linear-gradient(135deg,#6366f1,#8b5cf6);box-shadow:0 4px 14px rgba(99,102,241,.35);">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
        </div>
        <div>
            <h1 class="text-xl font-extrabold text-slate-900" style="letter-spacing:-.02em;">Niveaux d'enseignement</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                <span class="font-semibold text-indigo-600">{{ $organization->name }}</span>
                · Configurez l'ordre et les intitulés de vos niveaux
            </p>
        </div>
    </div>
    <a href="{{ route('levels.create') }}" class="btn-primary shrink-0 gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Nouveau niveau
    </a>
</div>

@if($levels->isEmpty())
{{-- ══ EMPTY STATE ══ --}}
<div class="rounded-2xl flex flex-col items-center justify-center py-16 px-6 text-center"
     style="background:#fff;border:2px dashed #e2e8f0;">
    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-4"
         style="background:linear-gradient(135deg,#eef2ff,#e0e7ff);">
        <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
        </svg>
    </div>
    <h3 class="text-base font-bold text-slate-800 mb-1">Aucun niveau configuré</h3>
    <p class="text-sm text-slate-400 mb-5 max-w-xs">Créez vos niveaux dans l'ordre : SIL, CP, CE1, CE2, CM1, CM2…</p>
    <a href="{{ route('levels.create') }}" class="btn-primary gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Créer le premier niveau
    </a>
</div>

@else
{{-- ══ TABLE ══ --}}
<div class="rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e2e8f0;box-shadow:0 2px 16px rgba(0,0,0,.04);">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0;">
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider" style="width:80px;">Ordre</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            Intitulé
                        </div>
                    </th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                            Salles
                        </div>
                    </th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            Matières
                        </div>
                    </th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Statut</th>
                    <th class="px-5 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($levels as $level)
                <tr class="hover:bg-indigo-50/20 transition group" style="border-top:1px solid #f1f5f9;">
                    {{-- Ordre --}}
                    <td class="px-5 py-4">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-extrabold"
                             style="background:linear-gradient(135deg,#eef2ff,#e0e7ff);color:#4f46e5;">
                            {{ $level->sort_order }}
                        </div>
                    </td>

                    {{-- Nom --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                                 style="background:linear-gradient(135deg,#6366f1,#8b5cf6);">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </div>
                            <span class="text-sm font-bold text-slate-900">{{ $level->name }}</span>
                        </div>
                    </td>

                    {{-- Salles --}}
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center gap-1.5 text-sm font-semibold"
                              style="{{ $level->classrooms_count > 0 ? 'color:#4f46e5;' : 'color:#94a3b8;' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            {{ $level->classrooms_count }} salle(s)
                        </span>
                    </td>

                    {{-- Matières --}}
                    <td class="px-5 py-4">
                        <a href="{{ route('subjects.index', $level) }}"
                           class="inline-flex items-center gap-1.5 text-sm font-semibold transition"
                           style="{{ isset($level->subjects_count) && $level->subjects_count > 0 ? 'color:#d97706;' : 'color:#94a3b8;' }}"
                           onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            {{ $level->subjects_count ?? 0 }} matière(s)
                        </a>
                    </td>

                    {{-- Statut --}}
                    <td class="px-5 py-4">
                        @if($level->is_active)
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold" style="background:#d1fae5;color:#065f46;">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Actif
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold" style="background:#f1f5f9;color:#64748b;">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Inactif
                        </span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('subjects.index', $level) }}"
                               class="inline-flex items-center gap-1 rounded-xl px-3 py-1.5 text-xs font-semibold transition"
                               style="background:#fef3c7;color:#92400e;"
                               onmouseover="this.style.background='#fde68a'"
                               onmouseout="this.style.background='#fef3c7'">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                Matières
                                @if(isset($level->subjects_count) && $level->subjects_count > 0)
                                    <span style="background:#f59e0b;color:#fff;border-radius:999px;font-size:.65rem;padding:.05rem .35rem;font-weight:700;">{{ $level->subjects_count }}</span>
                                @endif
                            </a>
                            <a href="{{ route('levels.edit', $level) }}"
                               class="inline-flex items-center gap-1 rounded-xl px-3 py-1.5 text-xs font-semibold text-indigo-600 transition"
                               style="background:#eef2ff;"
                               onmouseover="this.style.background='#e0e7ff'"
                               onmouseout="this.style.background='#eef2ff'">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Modifier
                            </a>
                            @if($level->classrooms_count === 0)
                            <form method="POST" action="{{ route('levels.destroy', $level) }}"
                                  onsubmit="return confirm('Supprimer le niveau « {{ $level->name }} » ?')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1 rounded-xl px-3 py-1.5 text-xs font-semibold text-red-600 transition"
                                        style="background:#fee2e2;"
                                        onmouseover="this.style.background='#fecaca'"
                                        onmouseout="this.style.background='#fee2e2'">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Supprimer
                                </button>
                            </form>
                            @else
                            <span class="inline-flex items-center gap-1 rounded-xl px-3 py-1.5 text-xs font-semibold text-slate-400 cursor-not-allowed" style="background:#f8fafc;" title="Supprimez d'abord les salles">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Verrouillé
                            </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 flex items-center gap-2" style="background:#f8fafc;border-top:1px solid #f1f5f9;">
        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="text-xs text-slate-400">Un niveau ne peut être supprimé que s'il n'a aucune salle rattachée.</p>
    </div>
</div>
@endif

@endsection
