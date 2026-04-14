@extends('layouts.app')
@section('title', 'Nouvel utilisateur')

@section('content')

{{-- Breadcrumb --}}
<div class="flex items-center gap-2 text-xs text-slate-500 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600 transition font-medium">Tableau de bord</a>
    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    <a href="{{ route('admin.organizations.index') }}" class="hover:text-indigo-600 transition font-medium">Établissements</a>
    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    <a href="{{ route('admin.organizations.users', $organization) }}" class="hover:text-indigo-600 transition font-medium">{{ $organization->name }}</a>
    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    <span class="text-slate-700 font-semibold">Nouvel utilisateur</span>
</div>

<div class="max-w-xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center gap-4 mb-6">
        <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0"
             style="background:linear-gradient(135deg,#3b82f6,#60a5fa);box-shadow:0 6px 16px rgba(59,130,246,.35);">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
        </div>
        <div>
            <h1 class="text-xl font-extrabold text-slate-900" style="letter-spacing:-.02em;">Nouvel utilisateur</h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Pour
                <span class="font-semibold text-indigo-600">{{ $organization->name }}</span>
                <span class="font-mono text-xs text-slate-400 ml-1">({{ $organization->code }})</span>
            </p>
        </div>
    </div>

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

        <div class="px-6 py-4 flex items-center gap-2" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span class="text-sm font-bold text-slate-700">Informations du compte</span>
        </div>

        <form method="POST" action="{{ route('admin.organizations.users.store', $organization) }}" class="p-6 space-y-4">
            @csrf

            {{-- Nom complet --}}
            <div>
                <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5" for="name">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Nom complet <span class="text-red-500 ml-0.5">*</span>
                </label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                       class="w-full px-4 py-2.5 text-sm rounded-xl outline-none transition"
                       style="background:#f8fafc;border:1.5px solid #e2e8f0;"
                       placeholder="Jean Dupont"
                       onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                       onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            {{-- Login --}}
            <div>
                <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5" for="login">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                    Identifiant (login) <span class="text-red-500 ml-0.5">*</span>
                </label>
                <input id="login" name="login" type="text" value="{{ old('login') }}" required
                       class="w-full px-4 py-2.5 text-sm font-mono rounded-xl outline-none transition"
                       style="background:#f8fafc;border:1.5px solid #e2e8f0;"
                       placeholder="jean.dupont"
                       onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                       onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                @error('login')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5" for="email">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Adresse e-mail <span class="text-red-500 ml-0.5">*</span>
                </label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2.5 text-sm rounded-xl outline-none transition"
                       style="background:#f8fafc;border:1.5px solid #e2e8f0;"
                       placeholder="jean.dupont@ecole.fr"
                       onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                       onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            {{-- Séparateur --}}
            <div class="flex items-center gap-3 py-1">
                <div class="flex-1 h-px" style="background:#f1f5f9;"></div>
                <span class="text-xs font-bold text-slate-400 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Sécurité
                </span>
                <div class="flex-1 h-px" style="background:#f1f5f9;"></div>
            </div>

            {{-- Mots de passe --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5" for="password">
                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Mot de passe <span class="text-red-500 ml-0.5">*</span>
                    </label>
                    <input id="password" name="password" type="password" required
                           class="w-full px-4 py-2.5 text-sm rounded-xl outline-none transition"
                           style="background:#f8fafc;border:1.5px solid #e2e8f0;"
                           placeholder="••••••••"
                           onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                           onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                    @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5" for="password_confirmation">
                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Confirmation <span class="text-red-500 ml-0.5">*</span>
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           class="w-full px-4 py-2.5 text-sm rounded-xl outline-none transition"
                           style="background:#f8fafc;border:1.5px solid #e2e8f0;"
                           placeholder="••••••••"
                           onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                           onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 pt-3" style="border-top:1px solid #f1f5f9;">
                <a href="{{ route('admin.organizations.users', $organization) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 transition"
                   style="background:#f1f5f9;border:1px solid #e2e8f0;"
                   onmouseover="this.style.background='#e2e8f0'"
                   onmouseout="this.style.background='#f1f5f9'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Annuler
                </a>
                <button type="submit" class="btn-primary gap-2"
                        style="background:linear-gradient(135deg,#3b82f6,#60a5fa);box-shadow:0 4px 14px rgba(59,130,246,.35);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Créer l'utilisateur
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
