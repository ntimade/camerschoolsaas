@extends('layouts.app')
@section('title', 'Salles de classe')
@section('page-title', 'Salles de classe')

@section('content')

{{-- Page header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.75rem;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#0ea5e9,#38bdf8);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(14,165,233,.35);">
            <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        </div>
        <div>
            <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Salles de classe</h1>
            <p style="font-size:.8rem;color:#64748b;margin:0;">
                {{ $organization->name }}
                <span style="margin:0 .35rem;color:#cbd5e1;">·</span>
                <span style="font-family:monospace;color:#0ea5e9;font-weight:600;background:#f0f9ff;padding:.1rem .4rem;border-radius:.3rem;">{{ $organization->code }}</span>
            </p>
        </div>
    </div>
    <a href="{{ route('classrooms.create') }}"
        style="display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#0ea5e9,#38bdf8);border-radius:.875rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(14,165,233,.35);transition:all .15s;"
        onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(14,165,233,.45)'"
        onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(14,165,233,.35)'">
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Nouvelle salle
    </a>
</div>

{{-- Table card --}}
<div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);overflow:hidden;">
    @if($classrooms->isEmpty())
        <div style="padding:4rem 2rem;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;">
            <div style="width:4rem;height:4rem;border-radius:1.25rem;background:linear-gradient(135deg,#f0f9ff,#e0f2fe);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;border:2px dashed #bae6fd;">
                <svg style="width:1.75rem;height:1.75rem;color:#0ea5e9;" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <p style="font-size:.9375rem;font-weight:700;color:#1e293b;margin:0 0 .4rem;">Aucune salle de classe</p>
            <p style="font-size:.8125rem;color:#94a3b8;margin:0 0 1.5rem;max-width:20rem;">Créez vos premières salles de classe et affectez-leur des élèves.</p>
            <a href="{{ route('classrooms.create') }}"
                style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#0ea5e9,#38bdf8);border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(14,165,233,.3);">
                <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Créer la première salle
            </a>
        </div>
    @else
        {{-- Table header --}}
        <div style="display:grid;grid-template-columns:1.5fr 2fr 1fr 1fr .8fr .8fr 1.2fr;gap:0;padding:.75rem 1.5rem;background:#f8fafc;border-bottom:1px solid #f1f5f9;">
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Niveau</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Salle</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Code</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Année</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Élèves</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Statut</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;text-align:right;">Actions</span>
        </div>
        @foreach($classrooms as $classroom)
        <div style="display:grid;grid-template-columns:1.5fr 2fr 1fr 1fr .8fr .8fr 1.2fr;gap:0;padding:.875rem 1.5rem;border-top:1px solid #f1f5f9;align-items:center;transition:background .15s;"
             onmouseover="this.style.background='rgba(14,165,233,.03)'" onmouseout="this.style.background='transparent'">

            {{-- Niveau --}}
            <div>
                @if($classroom->educationLevel)
                    <div style="display:inline-flex;align-items:center;gap:.4rem;">
                        <div style="width:1.5rem;height:1.5rem;border-radius:.4rem;background:linear-gradient(135deg,#eef2ff,#e0e7ff);color:#4f46e5;font-size:.6rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">{{ $classroom->educationLevel->sort_order }}</div>
                        <span style="font-size:.8125rem;font-weight:600;color:#1e293b;">{{ $classroom->educationLevel->name }}</span>
                    </div>
                @else
                    <span style="color:#94a3b8;font-size:.8125rem;">—</span>
                @endif
            </div>

            {{-- Nom --}}
            <div style="font-weight:700;color:#0f172a;font-size:.875rem;">{{ $classroom->name }}</div>

            {{-- Code --}}
            <div>
                @if($classroom->code)
                    <span style="font-family:monospace;font-size:.75rem;color:#64748b;background:#f8fafc;padding:.2rem .5rem;border-radius:.4rem;border:1px solid #f1f5f9;">{{ $classroom->code }}</span>
                @else
                    <span style="color:#cbd5e1;font-size:.8rem;">—</span>
                @endif
            </div>

            {{-- Année --}}
            <div style="font-size:.8125rem;color:#64748b;">{{ $classroom->academic_year ?: '—' }}</div>

            {{-- Élèves --}}
            <div>
                <span style="display:inline-flex;align-items:center;gap:.3rem;font-weight:700;color:#0f172a;font-size:.8125rem;">
                    <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/>
                    </svg>
                    {{ $classroom->students_count }}
                </span>
            </div>

            {{-- Statut --}}
            <div>
                @if($classroom->is_active)
                    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .625rem;background:#dcfce7;border-radius:999px;font-size:.7rem;font-weight:600;color:#16a34a;">
                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#22c55e;"></span>Active
                    </span>
                @else
                    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .625rem;background:#f1f5f9;border-radius:999px;font-size:.7rem;font-weight:600;color:#64748b;">
                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#94a3b8;"></span>Inactive
                    </span>
                @endif
            </div>

            {{-- Actions --}}
            <div style="display:flex;align-items:center;justify-content:flex-end;gap:.3rem;flex-wrap:wrap;">
                <a href="{{ route('classrooms.show', $classroom) }}"
                    style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .625rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#64748b;text-decoration:none;transition:all .15s;"
                    onmouseover="this.style.background='#f1f5f9';this.style.borderColor='#cbd5e1'" onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Voir
                </a>
                <a href="{{ route('classrooms.edit', $classroom) }}"
                    style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .625rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#64748b;text-decoration:none;transition:all .15s;"
                    onmouseover="this.style.background='#f1f5f9';this.style.borderColor='#cbd5e1'" onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Modifier
                </a>
                <a href="{{ route('students.create', ['classroom_id' => $classroom->id]) }}"
                    style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .625rem;background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#15803d;text-decoration:none;transition:all .15s;"
                    onmouseover="this.style.background='#dcfce7';this.style.borderColor='#86efac'" onmouseout="this.style.background='#f0fdf4';this.style.borderColor='#bbf7d0'">
                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Élève
                </a>
                <form action="{{ route('classrooms.destroy', $classroom) }}" method="POST" onsubmit="return confirm('Supprimer cette salle de classe ?');" style="display:inline;">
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

        {{-- Bottom bar --}}
        <div style="padding:.75rem 1.5rem;background:#f8fafc;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:.5rem;">
            <svg style="width:.875rem;height:.875rem;color:#94a3b8;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p style="font-size:.75rem;color:#94a3b8;margin:0;">{{ $classrooms->count() }} salle(s) au total</p>
        </div>
    @endif
</div>
@endsection
