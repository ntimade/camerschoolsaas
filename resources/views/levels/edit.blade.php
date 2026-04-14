@extends('layouts.app')
@section('title', 'Modifier ' . $level->name)
@section('page-title', 'Modifier le niveau')

@section('content')
<div style="max-width:520px;">

    {{-- Breadcrumb --}}
    <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.5rem;font-size:.8rem;">
        <a href="{{ route('levels.index') }}" style="color:#6366f1;text-decoration:none;font-weight:500;display:flex;align-items:center;gap:.35rem;"
           onmouseover="this.style.color='#4f46e5'" onmouseout="this.style.color='#6366f1'">
            <svg style="width:.9rem;height:.9rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
            </svg>
            Niveaux
        </a>
        <svg style="width:.8rem;height:.8rem;color:#cbd5e1;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span style="color:#1e293b;font-weight:600;">{{ $level->name }}</span>
        <svg style="width:.8rem;height:.8rem;color:#cbd5e1;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span style="color:#64748b;">Modifier</span>
    </div>

    {{-- Header card --}}
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);overflow:hidden;margin-bottom:1.25rem;">
        <div style="padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:1rem;">
            <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#6366f1,#818cf8);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(99,102,241,.35);">
                <span style="font-size:1.1rem;font-weight:800;color:#fff;">{{ $level->sort_order }}</span>
            </div>
            <div style="flex:1;">
                <div style="display:flex;align-items:center;gap:.625rem;">
                    <h2 style="font-size:1rem;font-weight:700;color:#1e293b;margin:0;">{{ $level->name }}</h2>
                    @if($level->is_active)
                        <span style="display:inline-flex;align-items:center;gap:.375rem;padding:.2rem .625rem;background:#dcfce7;border-radius:999px;font-size:.7rem;font-weight:600;color:#16a34a;">
                            <span style="width:.45rem;height:.45rem;border-radius:50%;background:#22c55e;"></span>Actif
                        </span>
                    @else
                        <span style="display:inline-flex;align-items:center;gap:.375rem;padding:.2rem .625rem;background:#f1f5f9;border-radius:999px;font-size:.7rem;font-weight:600;color:#64748b;">
                            <span style="width:.45rem;height:.45rem;border-radius:50%;background:#94a3b8;"></span>Inactif
                        </span>
                    @endif
                </div>
                <p style="font-size:.8rem;color:#94a3b8;margin:.15rem 0 0;">Modifier les informations de ce niveau</p>
            </div>
        </div>

        {{-- Error alert --}}
        @if($errors->any())
        <div style="margin:1.25rem 1.5rem 0;padding:1rem 1.25rem;background:linear-gradient(135deg,#fef2f2,#fff);border:1px solid #fecaca;border-radius:1rem;display:flex;align-items:flex-start;gap:.875rem;">
            <div style="width:2rem;height:2rem;border-radius:.625rem;background:linear-gradient(135deg,#ef4444,#f87171);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:1rem;height:1rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </div>
            <div>
                <p style="font-size:.8125rem;font-weight:600;color:#dc2626;margin:0 0 .35rem;">Veuillez corriger les erreurs suivantes&nbsp;:</p>
                <ul style="margin:0;padding-left:1.1rem;font-size:.8rem;color:#ef4444;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('levels.update', $level) }}" style="padding:1.5rem;display:flex;flex-direction:column;gap:1.25rem;">
            @csrf @method('PUT')

            {{-- Intitulé --}}
            <div>
                <label for="name" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                    <svg style="width:.875rem;height:.875rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a2 2 0 012-2z"/>
                    </svg>
                    Intitulé du niveau <span style="color:#ef4444;">*</span>
                </label>
                <input id="name" name="name" type="text"
                    value="{{ old('name', $level->name) }}" required
                    style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:1rem;font-weight:700;color:#1e293b;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;"
                    onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                @error('name')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
            </div>

            {{-- Ordre --}}
            <div>
                <label for="sort_order" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                    <svg style="width:.875rem;height:.875rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4"/>
                    </svg>
                    Ordre d'affichage <span style="color:#ef4444;">*</span>
                </label>
                <input id="sort_order" name="sort_order" type="number" min="1"
                    value="{{ old('sort_order', $level->sort_order) }}" required
                    style="width:7rem;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.9375rem;font-weight:700;color:#4f46e5;text-align:center;background:#fafafa;outline:none;transition:border-color .15s,box-shadow .15s;"
                    onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                <p style="margin:.4rem 0 0;font-size:.75rem;color:#94a3b8;">1 = premier niveau</p>
                @error('sort_order')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
            </div>

            {{-- Statut actif --}}
            <div style="padding:1rem 1.125rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.875rem;">
                <label for="is_active" style="display:flex;align-items:center;gap:.75rem;cursor:pointer;">
                    <div style="position:relative;flex-shrink:0;">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                            {{ old('is_active', $level->is_active) ? 'checked' : '' }}
                            style="width:1.1rem;height:1.1rem;accent-color:#4f46e5;cursor:pointer;">
                    </div>
                    <div>
                        <p style="font-size:.8125rem;font-weight:600;color:#1e293b;margin:0 0 .1rem;">Niveau actif</p>
                        <p style="font-size:.75rem;color:#94a3b8;margin:0;">Les élèves peuvent être inscrits dans ce niveau</p>
                    </div>
                </label>
            </div>

            {{-- Actions --}}
            <div style="display:flex;justify-content:flex-end;gap:.625rem;padding-top:.75rem;border-top:1px solid #f1f5f9;">
                <a href="{{ route('levels.index') }}"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#64748b;text-decoration:none;transition:all .15s;"
                    onmouseover="this.style.background='#f1f5f9';this.style.borderColor='#cbd5e1'"
                    onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                    <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Annuler
                </a>
                <button type="submit"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.25rem;background:linear-gradient(135deg,#6366f1,#818cf8);border:none;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#fff;cursor:pointer;transition:all .15s;box-shadow:0 2px 8px rgba(99,102,241,.35);"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(99,102,241,.45)'"
                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(99,102,241,.35)'">
                    <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
