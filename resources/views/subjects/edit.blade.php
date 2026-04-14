@extends('layouts.app')
@section('title', 'Modifier — ' . $subject->name)

@section('content')

{{-- Header --}}
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.75rem;">
    <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#f59e0b,#fbbf24);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(245,158,11,.35);">
        <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
        </svg>
    </div>
    <div style="flex:1;">
        <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:.2rem;">
            <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0;">{{ $subject->name }}</h1>
            @if($subject->color)
                <span style="width:.75rem;height:.75rem;border-radius:50%;background:{{ $subject->color }};flex-shrink:0;box-shadow:0 1px 3px rgba(0,0,0,.15);"></span>
            @endif
            @if($subject->is_active)
                <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.15rem .5rem;background:#f0fdf4;border-radius:999px;font-size:.7rem;font-weight:600;color:#15803d;">
                    <span style="width:.35rem;height:.35rem;border-radius:50%;background:#22c55e;"></span>Active
                </span>
            @else
                <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.15rem .5rem;background:#f8fafc;border-radius:999px;font-size:.7rem;font-weight:600;color:#94a3b8;">
                    <span style="width:.35rem;height:.35rem;border-radius:50%;background:#cbd5e1;"></span>Inactive
                </span>
            @endif
        </div>
        <p style="font-size:.8rem;color:#64748b;margin:0;">
            <a href="{{ route('levels.index') }}" style="color:#94a3b8;text-decoration:none;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='#94a3b8'">Niveaux</a>
            <span style="margin:0 .3rem;color:#e2e8f0;">›</span>
            <a href="{{ route('subjects.index', $level) }}" style="color:#94a3b8;text-decoration:none;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='#94a3b8'">{{ $level->name }}</a>
            <span style="margin:0 .3rem;color:#e2e8f0;">›</span>
            <span style="color:#f59e0b;font-weight:600;">Modifier</span>
        </p>
    </div>
</div>

{{-- Errors --}}
@if($errors->any())
    <div style="display:flex;align-items:flex-start;gap:.625rem;padding:.875rem 1rem;background:#fff5f5;border:1px solid #fecaca;border-radius:.875rem;margin-bottom:1.25rem;">
        <svg style="width:1rem;height:1rem;color:#dc2626;flex-shrink:0;margin-top:.1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:.2rem;">
            @foreach($errors->all() as $error)
                <li style="font-size:.8125rem;color:#dc2626;font-weight:500;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Form card --}}
<div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);max-width:560px;">
    <form method="POST" action="{{ route('subjects.update', [$level, $subject]) }}">
        @csrf
        @method('PUT')

        <div style="padding:1.75rem;display:flex;flex-direction:column;gap:1.25rem;">

            {{-- Nom --}}
            <div>
                <label style="display:flex;align-items:center;gap:.375rem;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">
                    <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Intitulé de la matière <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $subject->name) }}" placeholder="ex : Mathématiques, Français, SVT…"
                    style="width:100%;padding:.65rem .875rem;border:1.5px solid {{ $errors->has('name') ? '#fca5a5' : '#e2e8f0' }};border-radius:.75rem;font-size:.9375rem;font-weight:600;color:#0f172a;outline:none;box-sizing:border-box;transition:border-color .15s,box-shadow .15s;"
                    onfocus="this.style.borderColor='#f59e0b';this.style.boxShadow='0 0 0 3px rgba(245,158,11,.12)'"
                    onblur="this.style.borderColor='{{ $errors->has('name') ? '#fca5a5' : '#e2e8f0' }}';this.style.boxShadow='none'"
                    required autofocus>
            </div>

            {{-- Coefficient + Notation + Ordre --}}
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;">
                <div>
                    <label style="display:flex;align-items:center;gap:.375rem;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">
                        <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                        Coefficient <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="number" name="coefficient" value="{{ old('coefficient', $subject->coefficient) }}" min="1" max="20"
                        style="width:100%;padding:.65rem .875rem;border:1.5px solid {{ $errors->has('coefficient') ? '#fca5a5' : '#e2e8f0' }};border-radius:.75rem;font-size:.9375rem;font-weight:700;color:#4f46e5;outline:none;box-sizing:border-box;text-align:center;transition:border-color .15s,box-shadow .15s;"
                        onfocus="this.style.borderColor='#f59e0b';this.style.boxShadow='0 0 0 3px rgba(245,158,11,.12)'"
                        onblur="this.style.borderColor='{{ $errors->has('coefficient') ? '#fca5a5' : '#e2e8f0' }}';this.style.boxShadow='none'"
                        required>
                </div>
                <div>
                    <label style="display:flex;align-items:center;gap:.375rem;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">
                        <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        Noté sur <span style="color:#ef4444;">*</span>
                    </label>
                    <select name="note_max"
                        style="width:100%;padding:.65rem .875rem;border:1.5px solid {{ $errors->has('note_max') ? '#fca5a5' : '#e2e8f0' }};border-radius:.75rem;font-size:.9375rem;font-weight:700;color:#0891b2;outline:none;box-sizing:border-box;text-align:center;background:#fff;cursor:pointer;transition:border-color .15s,box-shadow .15s;"
                        onfocus="this.style.borderColor='#f59e0b';this.style.boxShadow='0 0 0 3px rgba(245,158,11,.12)'"
                        onblur="this.style.borderColor='{{ $errors->has('note_max') ? '#fca5a5' : '#e2e8f0' }}';this.style.boxShadow='none'"
                        required>
                        @foreach([5, 10, 20, 40, 50] as $val)
                            <option value="{{ $val }}" {{ old('note_max', $subject->note_max) == $val ? 'selected' : '' }}>/{{ $val }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:flex;align-items:center;gap:.375rem;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">
                        <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        Ordre <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $subject->sort_order) }}" min="1"
                        style="width:100%;padding:.65rem .875rem;border:1.5px solid {{ $errors->has('sort_order') ? '#fca5a5' : '#e2e8f0' }};border-radius:.75rem;font-size:.9375rem;font-weight:700;color:#0f172a;outline:none;box-sizing:border-box;text-align:center;transition:border-color .15s,box-shadow .15s;"
                        onfocus="this.style.borderColor='#f59e0b';this.style.boxShadow='0 0 0 3px rgba(245,158,11,.12)'"
                        onblur="this.style.borderColor='{{ $errors->has('sort_order') ? '#fca5a5' : '#e2e8f0' }}';this.style.boxShadow='none'"
                        required>
                </div>
            </div>

            {{-- Couleur --}}
            <div>
                <label style="display:flex;align-items:center;gap:.375rem;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">
                    <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                    Couleur <span style="color:#94a3b8;font-weight:500;">(optionnel)</span>
                </label>
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <input type="color" name="color" value="{{ old('color', $subject->color ?? '#f59e0b') }}" id="colorPicker"
                        style="width:3rem;height:2.5rem;border:1.5px solid #e2e8f0;border-radius:.625rem;cursor:pointer;padding:.2rem;background:#fff;">
                    <input type="text" id="colorText" value="{{ old('color', $subject->color ?? '#f59e0b') }}"
                        placeholder="#f59e0b"
                        style="flex:1;padding:.65rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;font-family:monospace;color:#374151;outline:none;transition:border-color .15s,box-shadow .15s;"
                        onfocus="this.style.borderColor='#f59e0b';this.style.boxShadow='0 0 0 3px rgba(245,158,11,.12)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'"
                        oninput="document.getElementById('colorPicker').value=this.value;document.querySelector('[name=color]').value=this.value;">
                    <script>
                        document.getElementById('colorPicker').addEventListener('input', function() {
                            document.getElementById('colorText').value = this.value;
                            document.querySelector('[name=color]').value = this.value;
                        });
                    </script>
                </div>
            </div>

            {{-- Statut --}}
            <div style="background:#f8fafc;border:1.5px solid #f1f5f9;border-radius:.875rem;padding:.875rem 1rem;">
                <label style="display:flex;align-items:center;gap:.75rem;cursor:pointer;">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $subject->is_active) ? 'checked' : '' }}
                        style="width:1rem;height:1rem;border-radius:.25rem;accent-color:#f59e0b;cursor:pointer;">
                    <div>
                        <p style="font-size:.8125rem;font-weight:700;color:#1e293b;margin:0 0 .1rem;">Matière active</p>
                        <p style="font-size:.75rem;color:#94a3b8;margin:0;">Une matière inactive n'apparaît pas dans les bulletins.</p>
                    </div>
                </label>
            </div>

        </div>

        {{-- Footer --}}
        <div style="padding:1rem 1.75rem;background:#f8fafc;border-top:1px solid #f1f5f9;border-radius:0 0 1.25rem 1.25rem;display:flex;align-items:center;justify-content:space-between;gap:.75rem;">
            <a href="{{ route('subjects.index', $level) }}"
                style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#64748b;text-decoration:none;transition:all .15s;"
                onmouseover="this.style.background='#f8fafc';this.style.borderColor='#cbd5e1'" onmouseout="this.style.background='#fff';this.style.borderColor='#e2e8f0'">
                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Annuler
            </a>
            <button type="submit"
                style="display:inline-flex;align-items:center;gap:.5rem;padding:.6rem 1.25rem;background:linear-gradient(135deg,#f59e0b,#fbbf24);border:none;border-radius:.75rem;font-size:.875rem;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 2px 8px rgba(245,158,11,.35);transition:all .15s;"
                onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(245,158,11,.45)'"
                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(245,158,11,.35)'">
                <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Enregistrer les modifications
            </button>
        </div>

    </form>
</div>

@endsection
