@extends('layouts.app')
@section('title', 'Nouvel établissement')

@section('content')

{{-- Breadcrumb --}}
<div class="flex items-center gap-2 text-xs text-slate-500 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600 transition font-medium">Tableau de bord</a>
    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    <a href="{{ route('admin.organizations.index') }}" class="hover:text-indigo-600 transition font-medium">Établissements</a>
    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    <span class="text-slate-700 font-semibold">Nouvel établissement</span>
</div>

<div class="max-w-xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center gap-4 mb-6">
        <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0"
             style="background:linear-gradient(135deg,#6366f1,#8b5cf6);box-shadow:0 6px 16px rgba(99,102,241,.35);">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1H4a1 1 0 01-1-1V10.5z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
            </svg>
        </div>
        <div>
            <h1 class="text-xl font-extrabold text-slate-900" style="letter-spacing:-.02em;">Nouvel établissement</h1>
            <p class="text-sm text-slate-500 mt-0.5">Un compte admin sera auto-généré à la création</p>
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('admin_credentials'))
    <div class="rounded-2xl p-4 mb-6 flex gap-3" style="background:#f0fdf4;border:1px solid #bbf7d0;">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:linear-gradient(135deg,#10b981,#34d399);">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <div>
            <p class="text-sm font-bold text-emerald-800">Établissement créé avec succès !</p>
            <p class="text-xs text-emerald-700 mt-1">Login admin : <strong class="font-mono">{{ session('admin_credentials.login') }}</strong> — Mot de passe : <strong class="font-mono">{{ session('admin_credentials.password') }}</strong></p>
            <p class="text-xs text-emerald-600 mt-0.5">Notez ces informations, elles ne seront plus affichées.</p>
        </div>
    </div>
    @endif

    {{-- Errors --}}
    @if($errors->any())
    <div class="rounded-2xl p-4 mb-6 flex gap-3" style="background:#fef2f2;border:1px solid #fecaca;">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:linear-gradient(135deg,#ef4444,#f87171);">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-sm font-bold text-red-800 mb-1">Veuillez corriger les erreurs :</p>
            <ul class="text-xs text-red-700 space-y-0.5">
                @foreach($errors->all() as $error)
                <li class="flex items-center gap-1"><span class="w-1 h-1 rounded-full bg-red-500"></span>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- Form card --}}
    <div class="rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e2e8f0;box-shadow:0 4px 24px rgba(0,0,0,.05);">

        {{-- Form header --}}
        <div class="px-6 py-4 flex items-center gap-2" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="text-sm font-bold text-slate-700">Informations de l'établissement</span>
        </div>

        <form method="POST" action="{{ route('admin.organizations.store') }}" class="p-6 space-y-5">
            @csrf

            {{-- Nom --}}
            <div>
                <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5" for="name">
                    <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    Nom de l'établissement <span class="text-red-500 ml-0.5">*</span>
                </label>
                <div class="relative">
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                           class="w-full pl-4 pr-4 py-2.5 text-sm rounded-xl outline-none transition"
                           style="background:#f8fafc;border:1.5px solid {{ $errors->has('name') ? '#ef4444' : '#e2e8f0' }};"
                           placeholder="Ex : Collège Saint-Michel"
                           onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                           onblur="this.style.borderColor='{{ $errors->has('name') ? '#ef4444' : '#e2e8f0' }}';this.style.boxShadow='none'">
                </div>
                @error('name')<p class="mt-1 text-xs text-red-600 flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
            </div>

            {{-- Code --}}
            <div>
                <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5" for="code">
                    <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                    Code d'établissement <span class="text-red-500 ml-0.5">*</span>
                </label>
                <div class="relative">
                    <input id="code" name="code" type="text" value="{{ old('code') }}" required
                           class="w-full pl-4 pr-4 py-2.5 text-sm font-mono rounded-xl outline-none transition"
                           style="background:#f8fafc;border:1.5px solid {{ $errors->has('code') ? '#ef4444' : '#e2e8f0' }};"
                           placeholder="Ex : CSM-001"
                           onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                           onblur="this.style.borderColor='{{ $errors->has('code') ? '#ef4444' : '#e2e8f0' }}';this.style.boxShadow='none'">
                </div>
                <p class="mt-1 text-xs text-slate-400">Identifiant unique utilisé pour la connexion des utilisateurs.</p>
                @error('code')<p class="mt-1 text-xs text-red-600 flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
            </div>

            {{-- Sous-système + Secteur --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5" for="subsystem">
                        <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                        Sous-système <span class="text-red-500 ml-0.5">*</span>
                    </label>
                    <select id="subsystem" name="subsystem" required
                            class="w-full px-4 py-2.5 text-sm rounded-xl outline-none transition cursor-pointer"
                            style="background:#f8fafc;border:1.5px solid #e2e8f0;"
                            onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                        <option value="francophone" {{ old('subsystem','francophone')==='francophone'?'selected':'' }}>🇫🇷 Francophone</option>
                        <option value="anglophone"  {{ old('subsystem')==='anglophone'?'selected':'' }}>🇬🇧 Anglophone</option>
                    </select>
                    @error('subsystem')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5" for="sector">
                        <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        Secteur <span class="text-red-500 ml-0.5">*</span>
                    </label>
                    <select id="sector" name="sector" required
                            class="w-full px-4 py-2.5 text-sm rounded-xl outline-none transition cursor-pointer"
                            style="background:#f8fafc;border:1.5px solid #e2e8f0;"
                            onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                        <option value="primaire"   {{ old('sector')==='primaire'?'selected':'' }}>📚 Primaire uniquement</option>
                        <option value="secondaire" {{ old('sector')==='secondaire'?'selected':'' }}>🎓 Secondaire uniquement</option>
                        <option value="les_deux"   {{ old('sector','les_deux')==='les_deux'?'selected':'' }}>📚🎓 Primaire et secondaire</option>
                    </select>
                    @error('sector')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Info auto-admin --}}
            <div class="rounded-xl p-3.5 flex gap-3" style="background:#eef2ff;border:1px solid #c7d2fe;">
                <svg class="w-4 h-4 text-indigo-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <p class="text-xs font-bold text-indigo-800">Compte administrateur auto-généré</p>
                    <p class="text-xs text-indigo-600 mt-0.5">Un login et mot de passe pour l'admin de cet établissement seront créés automatiquement et affichés une seule fois.</p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 pt-2" style="border-top:1px solid #f1f5f9;">
                <a href="{{ route('admin.organizations.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 transition"
                   style="background:#f1f5f9;border:1px solid #e2e8f0;"
                   onmouseover="this.style.background='#e2e8f0'"
                   onmouseout="this.style.background='#f1f5f9'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    Annuler
                </a>
                <button type="submit" class="btn-primary gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Créer l'établissement
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
