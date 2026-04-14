@extends('layouts.app')
@section('title', $classroom->name)
@section('page-title', $classroom->name)

@section('content')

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
    <span style="color:#64748b;">{{ $classroom->name }}</span>
</div>

{{-- Header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:3.5rem;height:3.5rem;border-radius:1rem;background:linear-gradient(135deg,#0ea5e9,#38bdf8);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 14px rgba(14,165,233,.35);">
            <svg style="width:1.6rem;height:1.6rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        </div>
        <div>
            <div style="display:flex;align-items:center;gap:.625rem;flex-wrap:wrap;">
                <h1 style="font-size:1.375rem;font-weight:800;color:#0f172a;margin:0;">{{ $classroom->name }}</h1>
                @if($classroom->is_active)
                    <span style="display:inline-flex;align-items:center;gap:.375rem;padding:.2rem .75rem;background:#dcfce7;border-radius:999px;font-size:.75rem;font-weight:600;color:#16a34a;">
                        <span style="width:.45rem;height:.45rem;border-radius:50%;background:#22c55e;"></span>Active
                    </span>
                @else
                    <span style="display:inline-flex;align-items:center;gap:.375rem;padding:.2rem .75rem;background:#f1f5f9;border-radius:999px;font-size:.75rem;font-weight:600;color:#64748b;">
                        <span style="width:.45rem;height:.45rem;border-radius:50%;background:#94a3b8;"></span>Inactive
                    </span>
                @endif
            </div>
            <p style="font-size:.8125rem;color:#64748b;margin:.3rem 0 0;display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
                @if($classroom->educationLevel)
                    <span style="display:inline-flex;align-items:center;gap:.25rem;">
                        <svg style="width:.75rem;height:.75rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                        Niveau {{ $classroom->educationLevel->sort_order }} · {{ $classroom->educationLevel->name }}
                    </span>
                @endif
                @if($classroom->academic_year)
                    <span style="color:#cbd5e1;">·</span>
                    <span>{{ $classroom->academic_year }}</span>
                @endif
                @if($classroom->code)
                    <span style="color:#cbd5e1;">·</span>
                    <span style="font-family:monospace;color:#0ea5e9;font-weight:600;background:#f0f9ff;padding:.1rem .4rem;border-radius:.3rem;font-size:.75rem;">{{ $classroom->code }}</span>
                @endif
            </p>
        </div>
    </div>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
        <a href="{{ route('classrooms.edit', $classroom) }}"
            style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#64748b;text-decoration:none;transition:all .15s;"
            onmouseover="this.style.background='#f1f5f9';this.style.borderColor='#cbd5e1'"
            onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
            <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Modifier la salle
        </a>
        <a href="{{ route('students.create', ['classroom_id' => $classroom->id]) }}"
            style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#0ea5e9,#38bdf8);border-radius:.875rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(14,165,233,.35);transition:all .15s;"
            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(14,165,233,.45)'"
            onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(14,165,233,.35)'">
            <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Ajouter un élève
        </a>
    </div>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:1rem;margin-bottom:1.5rem;">
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:1.25rem 1.5rem;display:flex;flex-direction:column;gap:.75rem;">
        <div style="width:2.25rem;height:2.25rem;border-radius:.625rem;background:linear-gradient(135deg,#dbeafe,#bfdbfe);display:flex;align-items:center;justify-content:center;">
            <svg style="width:1.1rem;height:1.1rem;color:#2563eb;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M15 6a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div>
            <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin:0 0 .25rem;">Élèves</p>
            <p style="font-size:2rem;font-weight:800;color:#0f172a;margin:0;line-height:1;">{{ $classroom->students->count() }}</p>
        </div>
    </div>
    @if($classroom->capacity)
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:1.25rem 1.5rem;display:flex;flex-direction:column;gap:.75rem;">
        <div style="width:2.25rem;height:2.25rem;border-radius:.625rem;background:linear-gradient(135deg,#d1fae5,#a7f3d0);display:flex;align-items:center;justify-content:center;">
            <svg style="width:1.1rem;height:1.1rem;color:#059669;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
            </svg>
        </div>
        <div>
            <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin:0 0 .25rem;">Capacité</p>
            <p style="font-size:2rem;font-weight:800;color:#0f172a;margin:0;line-height:1;">{{ $classroom->capacity }}</p>
        </div>
    </div>
    @endif
</div>

{{-- Liste élèves --}}
<div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);overflow:hidden;">
    <div style="padding:1rem 1.5rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
        <div style="display:flex;align-items:center;gap:.75rem;">
            <div style="width:2rem;height:2rem;border-radius:.5rem;background:linear-gradient(135deg,#dbeafe,#bfdbfe);display:flex;align-items:center;justify-content:center;">
                <svg style="width:1rem;height:1rem;color:#2563eb;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M15 6a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <span style="font-size:.875rem;font-weight:700;color:#1e293b;">Élèves de la classe</span>
        </div>
        <span style="font-size:.8rem;color:#94a3b8;font-weight:500;">{{ $classroom->students->count() }} élève(s)</span>
    </div>

    @if($classroom->students->isEmpty())
        <div style="padding:3.5rem 2rem;display:flex;flex-direction:column;align-items:center;text-align:center;">
            <div style="width:3.5rem;height:3.5rem;border-radius:1rem;background:linear-gradient(135deg,#f0fdf4,#dcfce7);display:flex;align-items:center;justify-content:center;margin-bottom:1rem;border:2px dashed #86efac;">
                <svg style="width:1.6rem;height:1.6rem;color:#22c55e;" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/>
                </svg>
            </div>
            <p style="font-size:.875rem;font-weight:600;color:#1e293b;margin:0 0 .35rem;">Aucun élève dans cette salle</p>
            <p style="font-size:.8rem;color:#94a3b8;margin:0 0 1.25rem;">Ajoutez des élèves pour commencer.</p>
            <a href="{{ route('students.create', ['classroom_id' => $classroom->id]) }}"
                style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#0ea5e9,#38bdf8);border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(14,165,233,.3);">
                <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Ajouter le premier élève
            </a>
        </div>
    @else
        {{-- Table header --}}
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr;gap:0;padding:.75rem 1.5rem;background:#f8fafc;border-bottom:1px solid #f1f5f9;">
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Élève</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Code</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Naissance</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Genre</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;text-align:right;">Actions</span>
        </div>
        @foreach($classroom->students as $student)
        @php
            $colors = ['#6366f1','#0ea5e9','#10b981','#f59e0b','#ec4899','#8b5cf6'];
            $color = $colors[crc32($student->last_name) % count($colors)];
        @endphp
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr;gap:0;padding:.875rem 1.5rem;border-top:1px solid #f1f5f9;align-items:center;transition:background .15s;"
             onmouseover="this.style.background='rgba(14,165,233,.03)'" onmouseout="this.style.background='transparent'">

            <div style="display:flex;align-items:center;gap:.75rem;">
                <div style="width:2.25rem;height:2.25rem;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;color:#fff;flex-shrink:0;background:{{ $color }};">
                    {{ strtoupper(substr($student->first_name,0,1).substr($student->last_name,0,1)) }}
                </div>
                <div>
                    <p style="font-weight:700;color:#0f172a;margin:0;font-size:.875rem;">{{ $student->last_name }} {{ $student->first_name }}</p>
                </div>
            </div>

            <div>
                @if($student->student_code)
                    <span style="font-family:monospace;font-size:.75rem;color:#64748b;background:#f8fafc;padding:.2rem .5rem;border-radius:.4rem;border:1px solid #f1f5f9;">{{ $student->student_code }}</span>
                @else
                    <span style="color:#cbd5e1;">—</span>
                @endif
            </div>

            <div style="font-size:.8125rem;color:#64748b;">{{ $student->date_of_birth?->format('d/m/Y') ?? '—' }}</div>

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

            <div style="text-align:right;">
                <a href="{{ route('students.edit', $student) }}"
                    style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .625rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#64748b;text-decoration:none;transition:all .15s;"
                    onmouseover="this.style.background='#f1f5f9';this.style.borderColor='#cbd5e1'" onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Modifier
                </a>
            </div>
        </div>
        @endforeach
    @endif
</div>
@endsection
