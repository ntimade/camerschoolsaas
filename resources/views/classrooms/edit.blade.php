@extends('layouts.app')
@section('title', 'Modifier ' . $classroom->name)
@section('page-title', 'Modifier la salle')

@section('content')
<div style="max-width:580px;">

    {{-- Breadcrumb --}}
    <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.5rem;font-size:.8rem;">
        <a href="{{ route('classrooms.index') }}" style="color:#0ea5e9;text-decoration:none;font-weight:500;display:flex;align-items:center;gap:.35rem;"
           onmouseover="this.style.color='#0284c7'" onmouseout="this.style.color='#0ea5e9'">
            <svg style="width:.9rem;height:.9rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            Salles de classe
        </a>
        <svg style="width:.8rem;height:.8rem;color:#cbd5e1;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span style="color:#1e293b;font-weight:600;">{{ $classroom->name }}</span>
        <svg style="width:.8rem;height:.8rem;color:#cbd5e1;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span style="color:#64748b;">Modifier</span>
    </div>

    {{-- Card --}}
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);overflow:hidden;">
        <div style="padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:1rem;">
            <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#0ea5e9,#38bdf8);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(14,165,233,.35);">
                <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div style="flex:1;">
                <div style="display:flex;align-items:center;gap:.625rem;">
                    <h2 style="font-size:1rem;font-weight:700;color:#1e293b;margin:0;">{{ $classroom->name }}</h2>
                    @if($classroom->is_active)
                        <span style="display:inline-flex;align-items:center;gap:.375rem;padding:.2rem .625rem;background:#dcfce7;border-radius:999px;font-size:.7rem;font-weight:600;color:#16a34a;">
                            <span style="width:.45rem;height:.45rem;border-radius:50%;background:#22c55e;"></span>Active
                        </span>
                    @else
                        <span style="display:inline-flex;align-items:center;gap:.375rem;padding:.2rem .625rem;background:#f1f5f9;border-radius:999px;font-size:.7rem;font-weight:600;color:#64748b;">
                            <span style="width:.45rem;height:.45rem;border-radius:50%;background:#94a3b8;"></span>Inactive
                        </span>
                    @endif
                </div>
                <p style="font-size:.8rem;color:#94a3b8;margin:.15rem 0 0;">Modifier les informations de cette salle</p>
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
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('classrooms.update', $classroom) }}" style="padding:1.5rem;display:flex;flex-direction:column;gap:1.25rem;">
            @csrf @method('PUT')

            {{-- Niveau --}}
            <div>
                <label for="education_level_id" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                    <svg style="width:.875rem;height:.875rem;color:#0ea5e9;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                    Niveau <span style="color:#ef4444;">*</span>
                </label>
                <select id="education_level_id" name="education_level_id" required
                    style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;font-weight:500;color:#1e293b;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;cursor:pointer;"
                    onfocus="this.style.borderColor='#0ea5e9';this.style.boxShadow='0 0 0 3px rgba(14,165,233,.1)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                    @foreach($educationLevels as $level)
                        <option value="{{ $level->id }}" {{ old('education_level_id', $classroom->education_level_id) == $level->id ? 'selected' : '' }}>
                            {{ $level->sort_order }}. {{ $level->name }}
                        </option>
                    @endforeach
                </select>
                @error('education_level_id')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
            </div>

            {{-- Nom de la salle --}}
            <div>
                <label for="name" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                    <svg style="width:.875rem;height:.875rem;color:#0ea5e9;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Nom de la salle <span style="color:#ef4444;">*</span>
                </label>
                <input id="name" name="name" type="text" value="{{ old('name', $classroom->name) }}" required
                    style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.9375rem;font-weight:600;color:#1e293b;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;"
                    onfocus="this.style.borderColor='#0ea5e9';this.style.boxShadow='0 0 0 3px rgba(14,165,233,.1)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                @error('name')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
            </div>

            {{-- Code + Capacité --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div>
                    <label for="code" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                        <svg style="width:.875rem;height:.875rem;color:#0ea5e9;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                        </svg>
                        Code
                    </label>
                    <input id="code" name="code" type="text" value="{{ old('code', $classroom->code) }}"
                        style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;font-family:monospace;color:#475569;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;"
                        onfocus="this.style.borderColor='#0ea5e9';this.style.boxShadow='0 0 0 3px rgba(14,165,233,.1)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                    @error('code')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="capacity" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                        <svg style="width:.875rem;height:.875rem;color:#0ea5e9;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M15 6a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Capacité
                    </label>
                    <input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', $classroom->capacity) }}"
                        style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;color:#475569;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;"
                        onfocus="this.style.borderColor='#0ea5e9';this.style.boxShadow='0 0 0 3px rgba(14,165,233,.1)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                    @error('capacity')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Année scolaire --}}
            <div>
                <label for="academic_year" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                    <svg style="width:.875rem;height:.875rem;color:#0ea5e9;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Année scolaire
                </label>
                <input id="academic_year" name="academic_year" type="text" value="{{ old('academic_year', $classroom->academic_year) }}"
                    style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;color:#475569;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;"
                    onfocus="this.style.borderColor='#0ea5e9';this.style.boxShadow='0 0 0 3px rgba(14,165,233,.1)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                @error('academic_year')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
            </div>

            {{-- Statut actif --}}
            <div style="padding:1rem 1.125rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.875rem;">
                <label for="is_active" style="display:flex;align-items:center;gap:.75rem;cursor:pointer;">
                    <input id="is_active" name="is_active" type="checkbox" value="1"
                        {{ old('is_active', $classroom->is_active) ? 'checked' : '' }}
                        style="width:1.1rem;height:1.1rem;accent-color:#0ea5e9;cursor:pointer;">
                    <div>
                        <p style="font-size:.8125rem;font-weight:600;color:#1e293b;margin:0 0 .1rem;">Salle active</p>
                        <p style="font-size:.75rem;color:#94a3b8;margin:0;">Les élèves peuvent être inscrits dans cette salle</p>
                    </div>
                </label>
            </div>

            {{-- Actions --}}
            <div style="display:flex;justify-content:flex-end;gap:.625rem;padding-top:.75rem;border-top:1px solid #f1f5f9;">
                <a href="{{ route('classrooms.index') }}"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#64748b;text-decoration:none;transition:all .15s;"
                    onmouseover="this.style.background='#f1f5f9';this.style.borderColor='#cbd5e1'"
                    onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                    <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Annuler
                </a>
                <button type="submit"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.25rem;background:linear-gradient(135deg,#0ea5e9,#38bdf8);border:none;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#fff;cursor:pointer;transition:all .15s;box-shadow:0 2px 8px rgba(14,165,233,.35);"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(14,165,233,.45)'"
                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(14,165,233,.35)'">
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
