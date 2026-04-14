@extends('layouts.app')
@section('title', 'Élèves')
@section('page-title', 'Élèves')

@section('content')

{{-- Page header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(16,185,129,.35);">
            <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M15 6a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div>
            <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Élèves</h1>
            <p style="font-size:.8rem;color:#64748b;margin:0;">
                {{ $organization->name }}
                <span style="margin:0 .35rem;color:#cbd5e1;">·</span>
                <span style="font-family:monospace;color:#10b981;font-weight:600;background:#f0fdf4;padding:.1rem .4rem;border-radius:.3rem;">{{ $organization->code }}</span>
            </p>
        </div>
    </div>
    <a href="{{ route('students.create') }}"
        style="display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#10b981,#34d399);border-radius:.875rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(16,185,129,.35);transition:all .15s;"
        onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(16,185,129,.45)'"
        onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(16,185,129,.35)'">
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Nouvel élève
    </a>
</div>

{{-- Filter bar --}}
<div style="background:#fff;border-radius:1rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:.875rem 1.25rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
    <form method="GET" action="{{ route('students.index') }}" style="display:flex;align-items:center;gap:.625rem;flex-wrap:wrap;flex:1;">
        <div style="display:flex;align-items:center;gap:.5rem;">
            <svg style="width:.875rem;height:.875rem;color:#94a3b8;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
            </svg>
            <label style="font-size:.8rem;font-weight:600;color:#374151;white-space:nowrap;">Filtrer par salle</label>
        </div>
        <select name="classroom_id" onchange="this.form.submit()"
            style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.625rem;font-size:.8125rem;color:#374151;background:#fff;outline:none;cursor:pointer;min-width:180px;"
            onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='#e2e8f0'">
            <option value="">Toutes les salles</option>
            @foreach($classrooms as $c)
                <option value="{{ $c->id }}" {{ request('classroom_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
        @if(request('classroom_id'))
            <a href="{{ route('students.index') }}"
                style="display:inline-flex;align-items:center;gap:.25rem;font-size:.8rem;color:#94a3b8;text-decoration:none;padding:.35rem .625rem;border-radius:.5rem;border:1px solid #e2e8f0;transition:all .15s;"
                onmouseover="this.style.color='#64748b';this.style.borderColor='#cbd5e1'"
                onmouseout="this.style.color='#94a3b8';this.style.borderColor='#e2e8f0'">
                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                Réinitialiser
            </a>
        @endif
    </form>
    <span style="font-size:.8rem;color:#94a3b8;font-weight:500;white-space:nowrap;">
        <span style="font-weight:700;color:#1e293b;">{{ $students->count() }}</span> élève(s)
    </span>
</div>

{{-- Table card --}}
<div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);overflow:hidden;">
    @if($students->isEmpty())
        <div style="padding:4rem 2rem;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;">
            <div style="width:4rem;height:4rem;border-radius:1.25rem;background:linear-gradient(135deg,#f0fdf4,#dcfce7);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;border:2px dashed #86efac;">
                <svg style="width:1.75rem;height:1.75rem;color:#22c55e;" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/>
                </svg>
            </div>
            <p style="font-size:.9375rem;font-weight:700;color:#1e293b;margin:0 0 .4rem;">Aucun élève trouvé</p>
            <p style="font-size:.8125rem;color:#94a3b8;margin:0 0 1.5rem;max-width:20rem;">Créez vos premières fiches élèves pour commencer.</p>
            <a href="{{ route('students.create') }}"
                style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#10b981,#34d399);border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(16,185,129,.3);">
                <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Ajouter un élève
            </a>
        </div>
    @else
        {{-- Table header --}}
        <div style="display:grid;grid-template-columns:2.5fr 1fr 1.5fr 1fr 1fr 1.2fr;gap:0;padding:.75rem 1.5rem;background:#f8fafc;border-bottom:1px solid #f1f5f9;">
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Élève</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Code</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Salle</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Naissance</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Genre</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;text-align:right;">Actions</span>
        </div>
        @foreach($students as $student)
        @php
            $colors = ['#6366f1','#0ea5e9','#10b981','#f59e0b','#ec4899','#8b5cf6'];
            $color = $colors[crc32($student->last_name) % count($colors)];
        @endphp
        <div style="display:grid;grid-template-columns:2.5fr 1fr 1.5fr 1fr 1fr 1.2fr;gap:0;padding:.875rem 1.5rem;border-top:1px solid #f1f5f9;align-items:center;transition:background .15s;"
             onmouseover="this.style.background='rgba(16,185,129,.03)'" onmouseout="this.style.background='transparent'">

            {{-- Élève --}}
            <div style="display:flex;align-items:center;gap:.75rem;">
                <div style="width:2.25rem;height:2.25rem;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;color:#fff;flex-shrink:0;background:{{ $color }};">
                    {{ strtoupper(substr($student->first_name,0,1).substr($student->last_name,0,1)) }}
                </div>
                <span style="font-weight:700;color:#0f172a;font-size:.875rem;">{{ $student->last_name }} {{ $student->first_name }}</span>
            </div>

            {{-- Code --}}
            <div>
                @if($student->student_code)
                    <span style="font-family:monospace;font-size:.75rem;color:#64748b;background:#f8fafc;padding:.2rem .5rem;border-radius:.4rem;border:1px solid #f1f5f9;">{{ $student->student_code }}</span>
                @else
                    <span style="color:#cbd5e1;">—</span>
                @endif
            </div>

            {{-- Salle --}}
            <div>
                @if($student->classroom)
                    <span style="font-size:.8125rem;color:#334155;font-weight:500;">{{ $student->classroom->name }}</span>
                @else
                    <span style="color:#94a3b8;font-size:.8125rem;">—</span>
                @endif
            </div>

            {{-- Naissance --}}
            <div style="font-size:.8125rem;color:#64748b;">{{ $student->date_of_birth?->format('d/m/Y') ?? '—' }}</div>

            {{-- Genre --}}
            <div>
                @if($student->gender === 'male')
                    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .625rem;background:#eef2ff;border-radius:999px;font-size:.7rem;font-weight:600;color:#4f46e5;">
                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#6366f1;"></span>Garçon
                    </span>
                @elseif($student->gender === 'female')
                    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .625rem;background:#fdf2f8;border-radius:999px;font-size:.7rem;font-weight:600;color:#be185d;">
                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#ec4899;"></span>Fille
                    </span>
                @else
                    <span style="color:#94a3b8;font-size:.8rem;">—</span>
                @endif
            </div>

            {{-- Actions --}}
            <div style="display:flex;align-items:center;justify-content:flex-end;gap:.3rem;">
                <a href="{{ route('students.show', $student) }}"
                    style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .625rem;background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#16a34a;text-decoration:none;transition:all .15s;"
                    onmouseover="this.style.background='#dcfce7';this.style.borderColor='#86efac'" onmouseout="this.style.background='#f0fdf4';this.style.borderColor='#bbf7d0'">
                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0M9 14l2 2 4-4"/></svg>
                    Carte
                </a>
                <a href="{{ route('students.edit', $student) }}"
                    style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .625rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#64748b;text-decoration:none;transition:all .15s;"
                    onmouseover="this.style.background='#f1f5f9';this.style.borderColor='#cbd5e1'" onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Modifier
                </a>
                <form action="{{ route('students.destroy', $student) }}" method="POST"
                    onsubmit="return confirm('Supprimer cet élève ?');" style="display:inline;">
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

        <div style="padding:.75rem 1.5rem;background:#f8fafc;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:.5rem;">
            <svg style="width:.875rem;height:.875rem;color:#94a3b8;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p style="font-size:.75rem;color:#94a3b8;margin:0;">{{ $students->count() }} élève(s) au total</p>
        </div>
    @endif
</div>
@endsection
