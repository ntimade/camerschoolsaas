@extends('layouts.app')
@section('title', $student->full_name . ' — Dossier élève')

@section('content')
<div style="max-width:900px;">

    {{-- Breadcrumb --}}
    <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.25rem;font-size:.8rem;">
        <a href="{{ route('students.index') }}" style="color:#10b981;text-decoration:none;font-weight:600;">← Élèves</a>
        <span style="color:#cbd5e1;">›</span>
        <span style="color:#64748b;">{{ $student->full_name }}</span>
    </div>

    @if(session('status'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.75rem;padding:.75rem 1rem;margin-bottom:1rem;font-size:.875rem;color:#15803d;font-weight:500;display:flex;align-items:center;gap:.5rem;">
        <svg style="width:.875rem;height:.875rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        {{ session('status') }}
    </div>
    @endif

    @php
        $avatarColors = ['#6366f1','#0ea5e9','#10b981','#f59e0b','#ec4899','#8b5cf6'];
        $avatarColor  = $avatarColors[crc32($student->last_name) % count($avatarColors)];
        $tab = request('tab', 'infos');
    @endphp

    {{-- En-tête élève --}}
    <div style="background:linear-gradient(135deg,#10b981,#059669);border-radius:1.25rem;padding:1.5rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:1.25rem;box-shadow:0 4px 20px rgba(16,185,129,.25);">
        @if($student->photo_url)
            <img src="{{ $student->photo_url }}" style="width:5rem;height:5.5rem;object-fit:cover;border-radius:1rem;border:3px solid rgba(255,255,255,.4);flex-shrink:0;">
        @else
            <div style="width:5rem;height:5.5rem;border-radius:1rem;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.75rem;font-weight:800;color:#fff;flex-shrink:0;border:3px solid rgba(255,255,255,.25);">
                {{ strtoupper(substr($student->first_name,0,1).substr($student->last_name,0,1)) }}
            </div>
        @endif
        <div style="flex:1;">
            <h1 style="font-size:1.5rem;font-weight:900;color:#fff;margin:0 0 .3rem;letter-spacing:-.02em;">
                {{ strtoupper($student->last_name) }} {{ $student->first_name }}
            </h1>
            <div style="display:flex;gap:.625rem;flex-wrap:wrap;align-items:center;">
                @if($student->classroom)
                    <span style="background:rgba(255,255,255,.2);color:#fff;font-size:.8rem;font-weight:700;padding:.2rem .75rem;border-radius:999px;">{{ $student->classroom->name }}</span>
                @endif
                @if($student->student_code)
                    <span style="background:rgba(255,255,255,.15);color:rgba(255,255,255,.9);font-size:.75rem;font-weight:600;padding:.2rem .625rem;border-radius:999px;font-family:monospace;">{{ $student->student_code }}</span>
                @endif
                @if($student->gender)
                    <span style="color:rgba(255,255,255,.8);font-size:.75rem;">{{ $student->gender === 'male' ? 'Masculin' : 'Féminin' }}</span>
                @endif
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:.5rem;align-items:flex-end;">
            <a href="{{ route('students.edit', $student) }}"
               style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:rgba(255,255,255,.2);border:1.5px solid rgba(255,255,255,.3);border-radius:.75rem;font-size:.8rem;font-weight:600;color:#fff;text-decoration:none;white-space:nowrap;">
                <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Modifier
            </a>
            <button onclick="document.getElementById('modal-move').style.display='flex'"
               style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.3);border-radius:.75rem;font-size:.8rem;font-weight:600;color:#fff;cursor:pointer;white-space:nowrap;">
                <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                Changer de classe
            </button>
            <a href="{{ route('payments.student', $student) }}"
               style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:rgba(255,255,255,.9);border:none;border-radius:.75rem;font-size:.8rem;font-weight:700;color:#059669;text-decoration:none;white-space:nowrap;">
                <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Paiements
            </a>
        </div>
    </div>

    {{-- Onglets --}}
    <div style="display:flex;gap:.375rem;margin-bottom:1.25rem;background:#f1f5f9;border-radius:.875rem;padding:.3rem;">
        @foreach(['infos'=>'Informations','carte'=>'Carte scolaire'] as $t => $label)
        <a href="{{ route('students.show', $student) }}?tab={{ $t }}"
           style="flex:1;text-align:center;padding:.5rem;border-radius:.625rem;font-size:.8125rem;font-weight:700;text-decoration:none;transition:all .15s;
               {{ $tab === $t ? 'background:#fff;color:#0f172a;box-shadow:0 1px 4px rgba(0,0,0,.08);' : 'color:#94a3b8;' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- ===== ONGLET INFORMATIONS ===== --}}
    @if($tab === 'infos')
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">

        {{-- Infos personnelles --}}
        <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;padding:1.5rem;box-shadow:0 1px 6px rgba(0,0,0,.04);">
            <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.25rem;">
                <div style="width:2rem;height:2rem;border-radius:.5rem;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;">
                    <svg style="width:.875rem;height:.875rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h3 style="font-size:.9375rem;font-weight:800;color:#0f172a;margin:0;">Informations personnelles</h3>
            </div>
            @php
                $infoRows = [
                    ['label' => 'Nom complet',       'value' => $student->full_name],
                    ['label' => 'Date de naissance', 'value' => $student->date_of_birth ? $student->date_of_birth->format('d/m/Y') . ' (' . $student->age . ' ans)' : '—'],
                    ['label' => 'Lieu de naissance', 'value' => $student->place_of_birth ?: '—'],
                    ['label' => 'Genre',             'value' => $student->gender === 'male' ? 'Masculin' : ($student->gender === 'female' ? 'Féminin' : '—')],
                    ['label' => 'Code élève',        'value' => $student->student_code ?: '—'],
                ];
            @endphp
            <div style="display:flex;flex-direction:column;gap:.625rem;">
                @foreach($infoRows as $row)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:.5rem .75rem;background:#f8fafc;border-radius:.625rem;">
                    <span style="font-size:.775rem;color:#64748b;font-weight:600;">{{ $row['label'] }}</span>
                    <span style="font-size:.8125rem;color:#0f172a;font-weight:700;">{{ $row['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Scolarité --}}
        <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;padding:1.5rem;box-shadow:0 1px 6px rgba(0,0,0,.04);">
            <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.25rem;">
                <div style="width:2rem;height:2rem;border-radius:.5rem;background:linear-gradient(135deg,#6366f1,#818cf8);display:flex;align-items:center;justify-content:center;">
                    <svg style="width:.875rem;height:.875rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 style="font-size:.9375rem;font-weight:800;color:#0f172a;margin:0;">Scolarité</h3>
            </div>
            @php
                $scholRows = [
                    ['label' => 'Établissement',  'value' => $student->organization->name],
                    ['label' => 'Classe',         'value' => $student->classroom?->name ?? '—'],
                    ['label' => 'Niveau',         'value' => $student->classroom?->educationLevel?->name ?? '—'],
                    ['label' => 'Année scolaire', 'value' => $student->classroom?->academic_year ?? '—'],
                ];
            @endphp
            <div style="display:flex;flex-direction:column;gap:.625rem;">
                @foreach($scholRows as $row)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:.5rem .75rem;background:#f8fafc;border-radius:.625rem;">
                    <span style="font-size:.775rem;color:#64748b;font-weight:600;">{{ $row['label'] }}</span>
                    <span style="font-size:.8125rem;color:#0f172a;font-weight:700;">{{ $row['value'] }}</span>
                </div>
                @endforeach
            </div>
            <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid #f1f5f9;">
                <a href="{{ route('payments.student', $student) }}"
                   style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:linear-gradient(135deg,#10b981,#059669);border-radius:.75rem;font-size:.8rem;font-weight:700;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(16,185,129,.3);">
                    <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Voir / Enregistrer les paiements
                </a>
            </div>
        </div>

    </div>
    @endif

    {{-- ===== ONGLET CARTE SCOLAIRE ===== --}}
    @if($tab === 'carte')
    <div style="display:flex;justify-content:flex-end;margin-bottom:.875rem;">
        <button onclick="window.print()"
            style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#10b981,#34d399);border:none;border-radius:.75rem;font-size:.8125rem;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 2px 8px rgba(16,185,129,.3);">
            <svg style="width:.8rem;height:.8rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Imprimer la carte
        </button>
    </div>
    <div id="card-print" style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 2px 16px rgba(0,0,0,.08);overflow:hidden;max-width:600px;margin:0 auto;">
        <div style="background:linear-gradient(135deg,#10b981,#059669);padding:1.25rem 1.5rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;">
            <div style="display:flex;align-items:center;gap:.875rem;">
                @if($student->organization->logo_url)
                    <img src="{{ $student->organization->logo_url }}" alt="Logo" style="width:3.5rem;height:3.5rem;object-fit:contain;background:rgba(255,255,255,.95);border-radius:.625rem;padding:.25rem;">
                @else
                    <div style="width:2.75rem;height:2.75rem;border-radius:.75rem;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;">
                        <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                @endif
                <div>
                    <p style="font-size:.65rem;font-weight:700;color:rgba(255,255,255,.75);margin:0 0 .2rem;text-transform:uppercase;letter-spacing:.08em;">Carte scolaire</p>
                    <p style="font-size:1rem;font-weight:800;color:#fff;margin:0;">{{ $student->organization->name }}</p>
                </div>
            </div>
            <div style="text-align:right;">
                @if($student->classroom)
                    <span style="font-size:.85rem;font-weight:800;color:#fff;background:rgba(255,255,255,.18);padding:.3rem .875rem;border-radius:.5rem;display:block;margin-bottom:.25rem;">{{ $student->classroom->name }}</span>
                @endif
                @if($student->classroom?->academic_year)
                    <span style="font-size:.75rem;color:rgba(255,255,255,.8);">Année {{ $student->classroom->academic_year }}</span>
                @endif
            </div>
        </div>
        <div style="padding:1.75rem;display:grid;grid-template-columns:auto 1fr;gap:2rem;align-items:start;">
            <div style="display:flex;flex-direction:column;align-items:center;gap:.75rem;">
                @if($student->photo_url)
                    <img src="{{ $student->photo_url }}" alt="Photo" style="width:9rem;height:10.5rem;object-fit:cover;border-radius:1rem;border:3px solid #e2e8f0;box-shadow:0 4px 16px rgba(0,0,0,.12);">
                @else
                    <div style="width:9rem;height:10.5rem;border-radius:1rem;background:{{ $avatarColor }};display:flex;align-items:center;justify-content:center;font-size:3rem;font-weight:800;color:#fff;border:3px solid #e2e8f0;">
                        {{ strtoupper(substr($student->first_name,0,1).substr($student->last_name,0,1)) }}
                    </div>
                @endif
                @if($student->student_code)
                    <div style="text-align:center;">
                        <p style="font-size:.6rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;margin:0 0 .2rem;">Code élève</p>
                        <span style="font-family:monospace;font-size:.8rem;font-weight:700;color:#0f172a;background:#f1f5f9;padding:.25rem .625rem;border-radius:.4rem;border:1px solid #e2e8f0;">{{ $student->student_code }}</span>
                    </div>
                @endif
            </div>
            <div>
                <h2 style="font-size:1.75rem;font-weight:800;color:#0f172a;margin:0 0 .375rem;letter-spacing:-.025em;">
                    {{ strtoupper($student->last_name) }}<br>
                    <span style="font-size:1.25rem;font-weight:600;color:#475569;">{{ $student->first_name }}</span>
                </h2>
                @if($student->classroom)
                <div style="display:inline-flex;align-items:center;gap:.5rem;padding:.35rem 1rem;background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:999px;margin-bottom:1.5rem;">
                    <span style="width:.5rem;height:.5rem;border-radius:50%;background:#10b981;"></span>
                    <span style="font-size:.8125rem;font-weight:700;color:#15803d;">
                        {{ $student->classroom->name }}
                        @if($student->classroom->educationLevel)&nbsp;·&nbsp;{{ $student->classroom->educationLevel->name }}@endif
                    </span>
                </div>
                @endif
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
                    @if($student->date_of_birth)
                    <div style="background:#f8fafc;border-radius:.875rem;border:1px solid #f1f5f9;padding:.875rem 1rem;">
                        <p style="font-size:.625rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;margin:0 0 .3rem;">Né(e) le</p>
                        <p style="font-size:.9rem;font-weight:700;color:#1e293b;margin:0;">{{ $student->date_of_birth->format('d/m/Y') }}</p>
                        @if($student->age !== null)<p style="font-size:.75rem;color:#64748b;margin:.15rem 0 0;">{{ $student->age }} ans</p>@endif
                    </div>
                    @endif
                    @if($student->place_of_birth)
                    <div style="background:#f8fafc;border-radius:.875rem;border:1px solid #f1f5f9;padding:.875rem 1rem;">
                        <p style="font-size:.625rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;margin:0 0 .3rem;">Lieu de naissance</p>
                        <p style="font-size:.9rem;font-weight:700;color:#1e293b;margin:0;">{{ $student->place_of_birth }}</p>
                    </div>
                    @endif
                    @if($student->gender)
                    <div style="background:#f8fafc;border-radius:.875rem;border:1px solid #f1f5f9;padding:.875rem 1rem;">
                        <p style="font-size:.625rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;margin:0 0 .3rem;">Genre</p>
                        <p style="font-size:.9rem;font-weight:700;color:#1e293b;margin:0;">{{ $student->gender === 'male' ? 'Masculin' : ($student->gender === 'female' ? 'Féminin' : '—') }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div style="padding:.875rem 1.5rem;background:#f8fafc;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:.75rem;color:#94a3b8;">Émis le {{ now()->format('d/m/Y') }}</span>
            <span style="font-size:.75rem;color:#94a3b8;font-style:italic;">Document non officiel</span>
        </div>
    </div>
    <style>
    @media print {
        body * { visibility: hidden !important; }
        #card-print, #card-print * { visibility: visible !important; }
        #card-print { position: fixed !important; top: 0 !important; left: 0 !important; width: 100% !important; box-shadow: none !important; border: none !important; border-radius: 0 !important; }
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    }
    </style>
    @endif

</div>

{{-- ═══════════════════════════════════════════════════════════════════════
     MODAL : Changer de classe
════════════════════════════════════════════════════════════════════════ --}}
@php
    $orgClassrooms = \App\Models\Classroom::where('organization_id', $student->organization_id)
        ->where('is_active', true)
        ->with('educationLevel')
        ->orderBy('name')
        ->get();
@endphp

<div id="modal-move"
    style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9999;align-items:center;justify-content:center;padding:1rem;"
    onclick="if(event.target===this) this.style.display='none'">
    <div style="background:#fff;border-radius:1.25rem;box-shadow:0 20px 60px rgba(0,0,0,.3);width:100%;max-width:440px;overflow:hidden;">
        {{-- Header modal --}}
        <div style="padding:1.25rem 1.5rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-size:1rem;font-weight:800;color:#fff;margin-bottom:.2rem;">Changer de classe</div>
                <div style="font-size:.75rem;color:rgba(255,255,255,.8);">{{ strtoupper($student->last_name) }} {{ $student->first_name }}</div>
            </div>
            <button onclick="document.getElementById('modal-move').style.display='none'"
                style="background:rgba(255,255,255,.2);border:none;border-radius:.5rem;padding:.35rem .5rem;cursor:pointer;color:#fff;">
                <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Classe actuelle --}}
        <div style="padding:1rem 1.5rem;background:#f8fafc;border-bottom:1px solid #e2e8f0;">
            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:.35rem;">Classe actuelle</div>
            <div style="font-size:.925rem;font-weight:700;color:#0f172a;">
                @if($student->classroom)
                    {{ $student->classroom->name }}
                    @if($student->classroom->educationLevel)
                        <span style="font-weight:500;color:#64748b;"> — {{ $student->classroom->educationLevel->name }}</span>
                    @endif
                @else
                    <span style="color:#94a3b8;font-style:italic;">Sans classe</span>
                @endif
            </div>
        </div>

        {{-- Formulaire --}}
        <form method="POST" action="{{ route('students.move-classroom', $student) }}"
            onsubmit="return confirm('Confirmer le transfert de cet élève vers la nouvelle classe ?')">
            @csrf @method('PATCH')
            <div style="padding:1.25rem 1.5rem;display:flex;flex-direction:column;gap:1rem;">

                {{-- Sélecteur nouvelle classe --}}
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Nouvelle classe</label>
                    @php
                        // Grouper les classes par niveau
                        $classesByLevel = $orgClassrooms->groupBy(fn($c) => $c->educationLevel?->name ?? 'Sans niveau');
                    @endphp
                    <select name="new_classroom_id" required
                        style="width:100%;padding:.6rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;font-weight:600;color:#374151;background:#fff;outline:none;"
                        onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'">
                        <option value="">— Choisir une classe —</option>
                        @foreach($classesByLevel as $lvlName => $lvlClassrooms)
                        <optgroup label="{{ $lvlName }}">
                            @foreach($lvlClassrooms as $cls)
                            <option value="{{ $cls->id }}" {{ $student->classroom_id === $cls->id ? 'disabled' : '' }}
                                style="{{ $student->classroom_id === $cls->id ? 'color:#94a3b8;' : '' }}">
                                {{ $cls->name }}{{ $student->classroom_id === $cls->id ? ' (actuelle)' : '' }}
                            </option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                </div>

                {{-- Boutons --}}
                <div style="display:flex;gap:.625rem;justify-content:flex-end;">
                    <button type="button" onclick="document.getElementById('modal-move').style.display='none'"
                        style="padding:.55rem 1.1rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#64748b;cursor:pointer;">
                        Annuler
                    </button>
                    <button type="submit"
                        style="display:inline-flex;align-items:center;gap:.5rem;padding:.55rem 1.25rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;border-radius:.75rem;font-size:.8125rem;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 2px 8px rgba(99,102,241,.35);">
                        <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        Confirmer le transfert
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Message de succès (status) --}}
@if(session('status'))
<div id="toast-status"
    style="position:fixed;bottom:1.5rem;right:1.5rem;background:#0f172a;color:#fff;padding:.875rem 1.25rem;border-radius:.875rem;font-size:.875rem;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,.25);z-index:9998;display:flex;align-items:center;gap:.625rem;max-width:380px;">
    <svg style="width:1rem;height:1rem;color:#10b981;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    {{ session('status') }}
</div>
<script>setTimeout(()=>{const t=document.getElementById('toast-status');if(t){t.style.transition='opacity .4s';t.style.opacity='0';setTimeout(()=>t.remove(),400);}},4000);</script>
@endif

@endsection
