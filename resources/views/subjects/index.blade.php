@extends('layouts.app')
@section('title', 'Matières — ' . $level->name)
@section('page-title', 'Matières')

@section('content')

{{-- Page header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#f59e0b,#fbbf24);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(245,158,11,.35);">
            <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <div>
            <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.15rem;">
                <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0;">Matières</h1>
                <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .625rem;background:#fef3c7;border-radius:999px;font-size:.7rem;font-weight:700;color:#92400e;">
                    <span style="width:.4rem;height:.4rem;border-radius:50%;background:#f59e0b;"></span>
                    Niveau {{ $level->sort_order }}
                </span>
            </div>
            <p style="font-size:.8rem;color:#64748b;margin:0;">
                <a href="{{ route('levels.index') }}" style="color:#94a3b8;text-decoration:none;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='#94a3b8'">Niveaux</a>
                <span style="margin:0 .3rem;color:#e2e8f0;">›</span>
                <span style="color:#f59e0b;font-weight:600;">{{ $level->name }}</span>
            </p>
        </div>
    </div>
    <a href="{{ route('subjects.create', $level) }}"
        style="display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#f59e0b,#fbbf24);border-radius:.875rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(245,158,11,.35);transition:all .15s;"
        onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(245,158,11,.45)'"
        onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(245,158,11,.35)'">
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Ajouter une matière
    </a>
</div>

{{-- Alerts --}}
@if(session('status'))
    <div style="display:flex;align-items:center;gap:.625rem;padding:.75rem 1rem;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.875rem;margin-bottom:1.25rem;">
        <svg style="width:1rem;height:1rem;color:#16a34a;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span style="font-size:.8125rem;color:#15803d;font-weight:500;">{{ session('status') }}</span>
    </div>
@endif
@if(session('error'))
    <div style="display:flex;align-items:center;gap:.625rem;padding:.75rem 1rem;background:#fff5f5;border:1px solid #fecaca;border-radius:.875rem;margin-bottom:1.25rem;">
        <svg style="width:1rem;height:1rem;color:#dc2626;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span style="font-size:.8125rem;color:#dc2626;font-weight:500;">{{ session('error') }}</span>
    </div>
@endif

{{-- Stats bar --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:1rem;margin-bottom:1.5rem;">
    <div style="background:#fff;border-radius:1rem;border:1px solid #e2e8f0;padding:1rem 1.25rem;display:flex;align-items:center;gap:.875rem;">
        <div style="width:2.25rem;height:2.25rem;border-radius:.625rem;background:linear-gradient(135deg,#fef3c7,#fde68a);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg style="width:1rem;height:1rem;color:#d97706;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <div>
            <p style="font-size:1.375rem;font-weight:800;color:#0f172a;margin:0;line-height:1;">{{ $subjects->count() }}</p>
            <p style="font-size:.7rem;color:#94a3b8;margin:.1rem 0 0;font-weight:600;">Matière(s)</p>
        </div>
    </div>
    <div style="background:#fff;border-radius:1rem;border:1px solid #e2e8f0;padding:1rem 1.25rem;display:flex;align-items:center;gap:.875rem;">
        <div style="width:2.25rem;height:2.25rem;border-radius:.625rem;background:linear-gradient(135deg,#f0fdf4,#dcfce7);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg style="width:1rem;height:1rem;color:#16a34a;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p style="font-size:1.375rem;font-weight:800;color:#0f172a;margin:0;line-height:1;">{{ $subjects->where('is_active', true)->count() }}</p>
            <p style="font-size:.7rem;color:#94a3b8;margin:.1rem 0 0;font-weight:600;">Active(s)</p>
        </div>
    </div>
    <div style="background:#fff;border-radius:1rem;border:1px solid #e2e8f0;padding:1rem 1.25rem;display:flex;align-items:center;gap:.875rem;">
        <div style="width:2.25rem;height:2.25rem;border-radius:.625rem;background:linear-gradient(135deg,#eef2ff,#e0e7ff);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg style="width:1rem;height:1rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
        </div>
        <div>
            <p style="font-size:1.375rem;font-weight:800;color:#0f172a;margin:0;line-height:1;">{{ $subjects->sum('coefficient') }}</p>
            <p style="font-size:.7rem;color:#94a3b8;margin:.1rem 0 0;font-weight:600;">Total coeff.</p>
        </div>
    </div>
</div>

{{-- Table card --}}
<div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);overflow:hidden;">
    @if($subjects->isEmpty())
        <div style="padding:4rem 2rem;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;">
            <div style="width:4rem;height:4rem;border-radius:1.25rem;background:linear-gradient(135deg,#fef9ee,#fef3c7);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;border:2px dashed #fcd34d;">
                <svg style="width:1.75rem;height:1.75rem;color:#f59e0b;" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <p style="font-size:.9375rem;font-weight:700;color:#1e293b;margin:0 0 .4rem;">Aucune matière configurée</p>
            <p style="font-size:.8125rem;color:#94a3b8;margin:0 0 1.5rem;max-width:22rem;">Ajoutez les matières enseignées dans ce niveau pour ce niveau scolaire.</p>
            <a href="{{ route('subjects.create', $level) }}"
                style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#f59e0b,#fbbf24);border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(245,158,11,.3);">
                <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Ajouter une matière
            </a>
        </div>
    @else
        {{-- Table header --}}
        <div style="display:grid;grid-template-columns:.4fr 2fr .6fr .6fr .8fr .8fr 1.2fr;gap:0;padding:.75rem 1.5rem;background:#f8fafc;border-bottom:1px solid #f1f5f9;">
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">#</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Matière</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Coeff.</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Notation</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Couleur</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Statut</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;text-align:right;">Actions</span>
        </div>

        @foreach($subjects as $subject)
        <div style="display:grid;grid-template-columns:.4fr 2fr .6fr .6fr .8fr .8fr 1.2fr;gap:0;padding:.875rem 1.5rem;border-top:1px solid #f1f5f9;align-items:center;transition:background .15s;"
             onmouseover="this.style.background='rgba(245,158,11,.03)'" onmouseout="this.style.background='transparent'">

            {{-- Ordre --}}
            <div>
                <span style="display:inline-flex;align-items:center;justify-content:center;width:1.5rem;height:1.5rem;border-radius:.375rem;background:#f8fafc;border:1px solid #e2e8f0;font-size:.7rem;font-weight:700;color:#94a3b8;">{{ $subject->sort_order }}</span>
            </div>

            {{-- Nom --}}
            <div style="display:flex;align-items:center;gap:.625rem;">
                @if($subject->color)
                    <span style="width:.75rem;height:.75rem;border-radius:50%;background:{{ $subject->color }};flex-shrink:0;box-shadow:0 1px 3px rgba(0,0,0,.15);"></span>
                @else
                    <span style="width:.75rem;height:.75rem;border-radius:50%;background:#e2e8f0;flex-shrink:0;"></span>
                @endif
                <span style="font-weight:700;color:#0f172a;font-size:.875rem;">{{ $subject->name }}</span>
            </div>

            {{-- Coefficient --}}
            <div>
                <span style="display:inline-flex;align-items:center;justify-content:center;min-width:1.75rem;height:1.75rem;padding:0 .4rem;background:#eef2ff;border-radius:.4rem;font-size:.8rem;font-weight:700;color:#4f46e5;">{{ $subject->coefficient }}</span>
            </div>

            {{-- Notation --}}
            <div>
                <span style="display:inline-flex;align-items:center;justify-content:center;min-width:2rem;height:1.75rem;padding:0 .5rem;background:#ecfeff;border-radius:.4rem;font-size:.8rem;font-weight:700;color:#0891b2;">/{{ $subject->note_max }}</span>
            </div>

            {{-- Couleur --}}
            <div>
                @if($subject->color)
                    <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.75rem;font-weight:600;color:#64748b;font-family:monospace;">
                        <span style="width:1rem;height:1rem;border-radius:.25rem;background:{{ $subject->color }};border:1px solid rgba(0,0,0,.1);"></span>
                        {{ $subject->color }}
                    </span>
                @else
                    <span style="color:#cbd5e1;font-size:.8rem;">—</span>
                @endif
            </div>

            {{-- Statut --}}
            <div>
                @if($subject->is_active)
                    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .625rem;background:#f0fdf4;border-radius:999px;font-size:.7rem;font-weight:600;color:#15803d;">
                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#22c55e;"></span>Active
                    </span>
                @else
                    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .625rem;background:#f8fafc;border-radius:999px;font-size:.7rem;font-weight:600;color:#94a3b8;">
                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#cbd5e1;"></span>Inactif
                    </span>
                @endif
            </div>

            {{-- Actions --}}
            <div style="display:flex;align-items:center;justify-content:flex-end;gap:.3rem;">
                <a href="{{ route('subjects.edit', [$level, $subject]) }}"
                    style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .625rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#64748b;text-decoration:none;transition:all .15s;"
                    onmouseover="this.style.background='#f1f5f9';this.style.borderColor='#cbd5e1'" onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Modifier
                </a>
                <form action="{{ route('subjects.destroy', [$level, $subject]) }}" method="POST"
                    onsubmit="return confirm('Supprimer la matière « {{ $subject->name }} » ?');" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit"
                        style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .625rem;background:#fff5f5;border:1.5px solid #fecaca;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#dc2626;cursor:pointer;transition:all .15s;"
                        onmouseover="this.style.background='#fee2e2';this.style.borderColor='#fca5a5'" onmouseout="this.style.background='#fff5f5';this.style.borderColor='#fecaca'">
                        <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Suppr.
                    </button>
                </form>
            </div>
        </div>
        @endforeach

        <div style="padding:.75rem 1.5rem;background:#f8fafc;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;gap:.5rem;">
            <div style="display:flex;align-items:center;gap:.5rem;">
                <svg style="width:.875rem;height:.875rem;color:#94a3b8;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p style="font-size:.75rem;color:#94a3b8;margin:0;">{{ $subjects->count() }} matière(s) · coeff. total : <strong style="color:#1e293b;">{{ $subjects->sum('coefficient') }}</strong> · notations : {{ $subjects->pluck('note_max')->unique()->sort()->values()->map(fn($v)=>'/'.$v)->implode(', ') }}</p>
            </div>
            <a href="{{ route('levels.index') }}" style="font-size:.75rem;color:#94a3b8;text-decoration:none;display:inline-flex;align-items:center;gap:.25rem;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='#94a3b8'">
                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Retour aux niveaux
            </a>
        </div>
    @endif
</div>

@endsection
