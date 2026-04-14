@extends('layouts.app')
@section('title', 'Saisie des notes — ' . $classroom->name)
@section('page-title', 'Saisie des notes')

@section('content')

@php $isClosed = !$sequence->is_open; @endphp

{{-- En-tête --}}
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem;flex-wrap:wrap;">
    <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,{{ $isClosed ? '#6366f1,#8b5cf6' : '#f59e0b,#fbbf24' }});display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba({{ $isClosed ? '99,102,241' : '245,158,11' }},.35);">
        <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    </div>
    <div style="flex:1;min-width:0;">
        <h1 style="font-size:1.15rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">
            {{ $sequence->label }} — {{ $classroom->name }}
        </h1>
        <p style="font-size:.8rem;color:#64748b;margin:0;">
            <a href="{{ route('grades.index') }}" style="color:#94a3b8;text-decoration:none;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='#94a3b8'">Compositions</a>
            <span style="margin:0 .3rem;color:#e2e8f0;">›</span>
            <span style="font-weight:600;color:#0f172a;">{{ $sequence->sequenceSetting->educationLevel->name }}</span>
            <span style="margin:0 .3rem;color:#e2e8f0;">›</span>
            <span style="font-weight:600;color:#0f172a;">{{ $classroom->name }}</span>
        </p>
    </div>
    {{-- Badge statut --}}
    @if($isClosed)
        <span style="display:inline-flex;align-items:center;gap:.4rem;padding:.35rem .875rem;border-radius:9999px;background:#f1f5f9;border:1.5px solid #e2e8f0;font-size:.75rem;font-weight:700;color:#64748b;flex-shrink:0;">
            SÉQUENCE TERMINÉE — correction possible
        </span>
    @else
        <span style="display:inline-flex;align-items:center;gap:.4rem;padding:.35rem .875rem;border-radius:9999px;background:#dcfce7;border:1px solid #86efac;font-size:.75rem;font-weight:700;color:#15803d;flex-shrink:0;">
            <span style="width:.45rem;height:.45rem;border-radius:50%;background:#10b981;animation:pulse 1.5s infinite;display:inline-block;"></span>
            EN COURS
        </span>
    @endif
</div>

@if(session('status'))
    <div style="display:flex;align-items:center;gap:.625rem;padding:.75rem 1rem;background:#f0fdf4;border:1px solid #86efac;border-radius:.875rem;margin-bottom:1rem;">
        <svg style="width:1rem;height:1rem;color:#16a34a;flex-shrink:0;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        <span style="font-size:.8125rem;font-weight:600;color:#15803d;">{{ session('status') }}</span>
    </div>
@endif

@if($students->isEmpty())
    <div style="text-align:center;padding:3rem;background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;">
        <p style="color:#94a3b8;font-size:.875rem;">Aucun élève dans cette classe.</p>
    </div>
@elseif($subjects->isEmpty())
    <div style="text-align:center;padding:3rem;background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;">
        <p style="color:#94a3b8;font-size:.875rem;margin-bottom:.75rem;">Aucune matière configurée pour ce niveau.</p>
        <a href="{{ route('levels.index') }}" style="color:#6366f1;font-size:.8rem;text-decoration:none;">Configurer les matières →</a>
    </div>
@else

{{-- Légende absences --}}
<div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.875rem;padding:.625rem .875rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.875rem;flex-wrap:wrap;">
    <span style="font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;">Légende absences :</span>
    <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .55rem;background:#dbeafe;border:1px solid #93c5fd;border-radius:.375rem;font-size:.72rem;font-weight:800;color:#1d4ed8;">AJ</span>
    <span style="font-size:.72rem;color:#64748b;">= Absent Justifié → exclu de la moyenne</span>
    <span style="width:1px;height:.875rem;background:#e2e8f0;flex-shrink:0;"></span>
    <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .55rem;background:#fee2e2;border:1px solid #fca5a5;border-radius:.375rem;font-size:.72rem;font-weight:800;color:#dc2626;">ANJ</span>
    <span style="font-size:.72rem;color:#64748b;">= Absent Non Justifié → compte comme <strong>0</strong></span>
</div>

{{-- Infos rapides --}}
<div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;flex-wrap:wrap;">
    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.3rem .75rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.625rem;font-size:.78rem;font-weight:700;color:#374151;">
        <svg style="width:.75rem;height:.75rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        {{ $students->count() }} élève(s)
    </span>
    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.3rem .75rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.625rem;font-size:.78rem;font-weight:700;color:#374151;">
        <svg style="width:.75rem;height:.75rem;color:#f59e0b;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/></svg>
        {{ $subjects->count() }} matière(s)
    </span>
    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.3rem .75rem;background:#eef2ff;border:1.5px solid #c7d2fe;border-radius:.625rem;font-size:.78rem;font-weight:700;color:#4f46e5;">
        Coeff. total : {{ $subjects->sum('coefficient') }}
    </span>
    <span id="progressBadge" style="display:inline-flex;align-items:center;gap:.35rem;padding:.3rem .75rem;background:#fffbeb;border:1.5px solid #fde68a;border-radius:.625rem;font-size:.78rem;font-weight:700;color:#b45309;">
        Rempli : <span id="progressCount">0</span> / {{ $students->count() * $subjects->count() }}
    </span>
</div>

<form method="POST" action="{{ route('grades.store', [$sequence, $classroom]) }}" id="gradeForm">
    @csrf

    {{-- Barre d'outils sticky --}}
    <div style="position:sticky;top:60px;z-index:40;background:rgba(255,255,255,.97);backdrop-filter:blur(12px);border:1.5px solid #e2e8f0;border-radius:1rem;padding:.625rem 1.125rem;margin-bottom:.875rem;display:flex;align-items:center;justify-content:flex-end;gap:.625rem;box-shadow:0 2px 12px rgba(0,0,0,.05);">
        @if(!$isClosed)
            <button type="button" onclick="fillAllAbsent('justified')"
                style="display:inline-flex;align-items:center;gap:.35rem;padding:.375rem .875rem;background:#eff6ff;border:1.5px solid #93c5fd;border-radius:.625rem;font-size:.75rem;font-weight:700;color:#1d4ed8;cursor:pointer;"
                onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">
                Tous AJ
            </button>
            <button type="button" onclick="fillAllAbsent('unjustified')"
                style="display:inline-flex;align-items:center;gap:.35rem;padding:.375rem .875rem;background:#fff5f5;border:1.5px solid #fca5a5;border-radius:.625rem;font-size:.75rem;font-weight:700;color:#dc2626;cursor:pointer;"
                onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fff5f5'">
                Tous ANJ
            </button>
        @endif
        <button type="submit"
            style="display:inline-flex;align-items:center;gap:.5rem;padding:.45rem 1.25rem;background:linear-gradient(135deg,{{ $isClosed ? '#6366f1,#8b5cf6' : '#f59e0b,#fbbf24' }});border:none;border-radius:.625rem;font-size:.8125rem;font-weight:800;color:#fff;cursor:pointer;box-shadow:0 2px 8px rgba({{ $isClosed ? '99,102,241' : '245,158,11' }},.3);"
            onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
            <svg style="width:.8rem;height:.8rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ $isClosed ? 'Enregistrer les corrections' : 'Enregistrer les notes' }}
        </button>
    </div>

    {{-- Tableau --}}
    <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #e2e8f0;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.04);">
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;min-width:500px;">
                <thead>
                    <tr style="background:#f8fafc;">
                        {{-- Colonne élève fixe --}}
                        <th style="padding:.75rem 1rem;text-align:left;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:2px solid #e2e8f0;white-space:nowrap;min-width:190px;position:sticky;left:0;background:#f8fafc;z-index:2;border-right:1px solid #e2e8f0;">
                            Élève
                        </th>
                        @foreach($subjects as $subject)
                            <th style="padding:.5rem .5rem;text-align:center;border-bottom:2px solid #e2e8f0;min-width:120px;">
                                <div style="display:flex;flex-direction:column;align-items:center;gap:.1rem;">
                                    <span style="display:inline-block;width:.45rem;height:.45rem;border-radius:50%;background:{{ $subject->color ?? '#6366f1' }};"></span>
                                    <span style="font-size:.7rem;font-weight:800;color:#0f172a;max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $subject->name }}">{{ $subject->name }}</span>
                                    <span style="font-size:.62rem;color:#94a3b8;font-weight:600;">Coef.{{ $subject->coefficient }} · /{{ $subject->note_max }}</span>
                                </div>
                            </th>
                        @endforeach
                        {{-- Colonne moyenne --}}
                        <th style="padding:.75rem .875rem;text-align:center;border-bottom:2px solid #e2e8f0;font-size:.7rem;font-weight:700;text-transform:uppercase;color:#64748b;white-space:nowrap;border-left:2px solid #e2e8f0;min-width:100px;background:#f0fdf4;">
                            Moy. /20
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        @php
                            $rowGrades   = $existingGrades->get($student->id, collect());
                            $avg         = $averages[$student->id] ?? null;
                        @endphp
                        <tr style="border-bottom:1px solid #f1f5f9;" onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background=''">

                            {{-- Nom --}}
                            <td style="padding:.5rem 1rem;position:sticky;left:0;background:#fff;z-index:1;border-right:1px solid #f1f5f9;">
                                <div style="display:flex;align-items:center;gap:.5rem;">
                                    <div style="width:1.625rem;height:1.625rem;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        <span style="font-size:.58rem;font-weight:800;color:#fff;">{{ strtoupper(substr($student->last_name,0,1)) }}</span>
                                    </div>
                                    <div>
                                        <div style="font-size:.7875rem;font-weight:700;color:#0f172a;white-space:nowrap;">{{ $student->full_name }}</div>
                                        @if($student->student_code)
                                            <div style="font-size:.65rem;color:#94a3b8;">{{ $student->student_code }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Notes --}}
                            @foreach($subjects as $subject)
                                @php
                                    $grade       = $rowGrades->get($subject->id);
                                    $absType     = $grade?->absence_type ?? null;
                                    // Rétrocompatibilité : si ancien absent=true sans absence_type → justified
                                    if (!$absType && $grade?->absent) $absType = 'justified';
                                    $isAJ        = ($absType === 'justified');
                                    $isANJ       = ($absType === 'unjustified');
                                    $noteVal     = $grade?->note ?? '';
                                    // Pour ANJ la note en DB = 0, on affiche — dans l'input
                                    if ($isANJ) $noteVal = '';
                                    // Couleur note
                                    $noteColor   = '#0f172a';
                                    if (!$isAJ && !$isANJ && $noteVal !== '') {
                                        $max      = $subject->note_max > 0 ? $subject->note_max : 20;
                                        $pct      = ($noteVal / $max) * 100;
                                        $noteColor = $pct >= 70 ? '#15803d' : ($pct >= 50 ? '#b45309' : '#dc2626');
                                    }
                                    // Style input selon état
                                    $inputDisabled = $isAJ || $isANJ;
                                    $inputBg    = $isAJ ? '#eff6ff' : ($isANJ ? '#fff5f5' : '#fff');
                                    $inputBord  = $isAJ ? '#93c5fd' : ($isANJ ? '#fca5a5' : ($noteVal !== '' ? '#86efac' : '#e2e8f0'));
                                    $inputColor = $isAJ ? '#1d4ed8' : ($isANJ ? '#dc2626' : $noteColor);
                                @endphp
                                <td style="padding:.3rem .375rem;text-align:center;vertical-align:middle;">
                                    <div style="display:flex;flex-direction:column;align-items:center;gap:.25rem;">

                                        {{-- Input note --}}
                                        <input
                                            type="number"
                                            name="grades[{{ $student->id }}][{{ $subject->id }}][note]"
                                            class="note-input"
                                            data-student="{{ $student->id }}"
                                            data-subject="{{ $subject->id }}"
                                            data-max="{{ $subject->note_max }}"
                                            data-coef="{{ $subject->coefficient }}"
                                            value="{{ $noteVal !== '' ? $noteVal : '' }}"
                                            min="0" max="{{ $subject->note_max }}" step="0.25"
                                            placeholder="—"
                                            {{ $inputDisabled ? 'disabled' : '' }}
                                            style="width:4.5rem;padding:.3rem .4rem;border:1.5px solid {{ $inputBord }};border-radius:.5rem;font-size:.8rem;font-weight:700;color:{{ $inputColor }};text-align:center;outline:none;background:{{ $inputBg }};transition:all .12s;"
                                            onfocus="this.style.borderColor='#f59e0b';this.style.boxShadow='0 0 0 3px rgba(245,158,11,.15)'"
                                            onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none';validateNote(this)"
                                            oninput="updateRowAverage({{ $student->id }})">

                                        {{-- Hidden absence_type — mis à jour par JS --}}
                                        <input type="hidden"
                                            class="absence-type-input"
                                            name="grades[{{ $student->id }}][{{ $subject->id }}][absence_type]"
                                            data-student="{{ $student->id }}"
                                            data-subject="{{ $subject->id }}"
                                            value="{{ $absType ?? '' }}">

                                        {{-- Boutons AJ / ANJ --}}
                                        <div style="display:flex;gap:.2rem;">
                                            <button type="button"
                                                class="abs-btn abs-btn-aj"
                                                data-student="{{ $student->id }}"
                                                data-subject="{{ $subject->id }}"
                                                onclick="setAbsence(this,'justified')"
                                                style="padding:.15rem .4rem;border-radius:.35rem;font-size:.62rem;font-weight:800;cursor:pointer;border:1.5px solid {{ $isAJ ? '#3b82f6' : '#e2e8f0' }};background:{{ $isAJ ? '#dbeafe' : '#fff' }};color:{{ $isAJ ? '#1d4ed8' : '#94a3b8' }};transition:all .12s;"
                                                title="Absent Justifié (exclu de la moyenne)">
                                                AJ
                                            </button>
                                            <button type="button"
                                                class="abs-btn abs-btn-anj"
                                                data-student="{{ $student->id }}"
                                                data-subject="{{ $subject->id }}"
                                                onclick="setAbsence(this,'unjustified')"
                                                style="padding:.15rem .4rem;border-radius:.35rem;font-size:.62rem;font-weight:800;cursor:pointer;border:1.5px solid {{ $isANJ ? '#ef4444' : '#e2e8f0' }};background:{{ $isANJ ? '#fee2e2' : '#fff' }};color:{{ $isANJ ? '#dc2626' : '#94a3b8' }};transition:all .12s;"
                                                title="Absent Non Justifié (= 0)">
                                                ANJ
                                            </button>
                                        </div>

                                        {{-- Observation --}}
                                        <input
                                            type="text"
                                            name="grades[{{ $student->id }}][{{ $subject->id }}][comment]"
                                            value="{{ $grade?->comment ?? '' }}"
                                            placeholder="Obs."
                                            maxlength="60"
                                            style="width:5.5rem;padding:.2rem .35rem;border:1px solid #e2e8f0;border-radius:.4rem;font-size:.6rem;color:#64748b;outline:none;background:#fafafa;margin-top:.1rem;"
                                            onfocus="this.style.borderColor='#a5b4fc';this.style.background='#fff'"
                                            onblur="this.style.borderColor='#e2e8f0';this.style.background='#fafafa'">

                                    </div>
                                </td>
                            @endforeach

                            {{-- Moyenne --}}
                            <td style="padding:.4rem .75rem;text-align:center;border-left:2px solid #e2e8f0;background:#f9fefb;">
                                @php
                                    $avgVal   = $avg ? $avg['avg'] : null;
                                    $avgBg    = !$avgVal ? '#f1f5f9'   : ($avgVal >= 14 ? '#dcfce7' : ($avgVal >= 10 ? '#fffbeb' : '#fee2e2'));
                                    $avgColor = !$avgVal ? '#94a3b8'   : ($avgVal >= 14 ? '#15803d' : ($avgVal >= 10 ? '#b45309' : '#dc2626'));
                                @endphp
                                <div id="avg-{{ $student->id }}"
                                    style="display:inline-flex;flex-direction:column;align-items:center;padding:.3rem .6rem;border-radius:.5rem;background:{{ $avgBg }};min-width:3.75rem;">
                                    <span style="font-size:.8125rem;font-weight:800;color:{{ $avgColor }};">
                                        {{ $avgVal ? number_format($avgVal, 2) : '—' }}
                                    </span>
                                    @if($avg)
                                        <span style="font-size:.6rem;color:{{ $avgColor }};opacity:.75;">
                                            {{ $avg['nb_noted'] }}/{{ $avg['total_sub'] }} mat.
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div style="padding:.75rem 1.25rem;background:#f8fafc;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;gap:.75rem;flex-wrap:wrap;">
            <a href="{{ route('grades.index') }}"
                style="display:inline-flex;align-items:center;gap:.375rem;padding:.45rem 1rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8rem;font-weight:600;color:#64748b;text-decoration:none;"
                onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Retour
            </a>
            <div style="display:flex;align-items:center;gap:.5rem;">
                <a href="{{ route('grades.recap', $sequence) }}"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.45rem 1rem;background:#eef2ff;border:1.5px solid #c7d2fe;border-radius:.75rem;font-size:.8rem;font-weight:700;color:#4f46e5;text-decoration:none;"
                    onmouseover="this.style.background='#e0e7ff'" onmouseout="this.style.background='#eef2ff'">
                    Récapitulatif
                </a>
                <button type="submit"
                    style="display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1.5rem;background:linear-gradient(135deg,{{ $isClosed ? '#6366f1,#8b5cf6' : '#f59e0b,#fbbf24' }});border:none;border-radius:.75rem;font-size:.875rem;font-weight:800;color:#fff;cursor:pointer;box-shadow:0 2px 8px rgba({{ $isClosed ? '99,102,241' : '245,158,11' }},.3);"
                    onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
                    <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    {{ $isClosed ? 'Enregistrer les corrections' : 'Enregistrer les notes' }}
                </button>
            </div>
        </div>
    </div>
</form>

@endif

<style>
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.3} }
.abs-btn:hover { transform: scale(1.08); }
</style>

<script>
// ── Données matières depuis PHP ────────────────────────────────────────────
const subjectsData = {
    @foreach($subjects as $subject)
    {{ $subject->id }}: { coef: {{ $subject->coefficient }}, max: {{ $subject->note_max }} },
    @endforeach
};
const totalSubjects = {{ $subjects->count() }};

// ── Valider et coloriser un input ─────────────────────────────────────────
function validateNote(input) {
    if (input.disabled) return;
    const max = parseFloat(input.dataset.max) || 20;
    const val = parseFloat(input.value);
    if (input.value === '') {
        input.style.borderColor = '#e2e8f0';
        input.style.color = '#0f172a';
        return;
    }
    if (isNaN(val) || val < 0 || val > max) {
        input.style.borderColor = '#fca5a5';
        input.style.color = '#dc2626';
        input.title = 'Note invalide (max ' + max + ')';
    } else {
        const pct = (val / max) * 100;
        if (pct >= 70)      { input.style.borderColor = '#86efac'; input.style.color = '#15803d'; }
        else if (pct >= 50) { input.style.borderColor = '#fde68a'; input.style.color = '#b45309'; }
        else                { input.style.borderColor = '#fca5a5'; input.style.color = '#dc2626'; }
        input.title = '';
    }
}

/**
 * Définit le type d'absence pour une cellule.
 * absType : 'justified' | 'unjustified' | '' (présent)
 * Si on reclique sur le bouton déjà actif → on désactive (présent)
 */
function setAbsence(btn, absType) {
    const cell      = btn.closest('td');
    const inp       = cell.querySelector('.note-input');
    const hidden    = cell.querySelector('.absence-type-input');
    const btnAJ     = cell.querySelector('.abs-btn-aj');
    const btnANJ    = cell.querySelector('.abs-btn-anj');
    const studentId = btn.dataset.student;

    // Toggle : si déjà actif, on revient à présent
    const currentType = hidden.value;
    const newType     = (currentType === absType) ? '' : absType;

    // Mettre à jour le hidden
    hidden.value = newType;

    // Reset les deux boutons
    resetAbsBtn(btnAJ);
    resetAbsBtn(btnANJ);

    // Activer le bouton sélectionné (si pas toggle-off)
    if (newType === 'justified') {
        activateBtn(btnAJ, '#dbeafe', '#3b82f6', '#1d4ed8');
        applyInputState(inp, true, '#eff6ff', '#93c5fd', '#1d4ed8', 'AJ');
    } else if (newType === 'unjustified') {
        activateBtn(btnANJ, '#fee2e2', '#ef4444', '#dc2626');
        applyInputState(inp, true, '#fff5f5', '#fca5a5', '#dc2626', 'ANJ');
    } else {
        // Présent
        applyInputState(inp, false, '#fff', '#e2e8f0', '#0f172a', '');
        validateNote(inp);
    }

    updateRowAverage(studentId);
    updateProgress();
}

function resetAbsBtn(btn) {
    btn.style.background   = '#fff';
    btn.style.borderColor  = '#e2e8f0';
    btn.style.color        = '#94a3b8';
}

function activateBtn(btn, bg, border, color) {
    btn.style.background   = bg;
    btn.style.borderColor  = border;
    btn.style.color        = color;
}

function applyInputState(inp, disabled, bg, border, color, placeholder) {
    inp.disabled           = disabled;
    inp.style.background   = bg;
    inp.style.borderColor  = border;
    inp.style.color        = color;
    if (disabled) {
        inp.value          = '';
    }
}

// ── Calcul moyenne pondérée /20 ────────────────────────────────────────────
// Règles :
//  - AJ  (justified)   → exclu complètement
//  - ANJ (unjustified) → 0 dans le numérateur, coef ajouté au dénominateur
//  - Présent avec note → (note/max * 20 * coef)
function updateRowAverage(studentId) {
    const row = document.querySelector(`.note-input[data-student="${studentId}"]`)?.closest('tr');
    if (!row) return;

    let sumPond = 0, sumCoef = 0, nbNoted = 0;

    row.querySelectorAll('.note-input').forEach(inp => {
        const subId    = parseInt(inp.dataset.subject);
        const hidden   = row.querySelector(`.absence-type-input[data-subject="${subId}"]`);
        const absType  = hidden ? hidden.value : '';

        const { coef, max } = subjectsData[subId] || { coef:1, max:20 };
        const safeMax  = max  > 0 ? max  : 20;
        const safeCoef = coef > 0 ? coef : 1;

        if (absType === 'justified') {
            // AJ → ignoré
            return;
        }
        if (absType === 'unjustified') {
            // ANJ → 0
            sumPond += 0;
            sumCoef += safeCoef;
            nbNoted++;
            return;
        }

        // Présent
        if (inp.value === '') return; // pas encore saisi
        const val = parseFloat(inp.value);
        if (isNaN(val)) return;

        sumPond += (val / safeMax * 20) * safeCoef;
        sumCoef += safeCoef;
        nbNoted++;
    });

    const cell = document.getElementById('avg-' + studentId);
    if (!cell) return;

    if (sumCoef === 0) {
        cell.innerHTML     = '<span style="font-size:.8125rem;font-weight:800;color:#94a3b8;">—</span>';
        cell.style.background = '#f1f5f9';
        return;
    }

    const avg    = sumPond / sumCoef;
    const avgFmt = avg.toFixed(2);
    let bg, color;
    if (avg >= 14)      { bg = '#dcfce7'; color = '#15803d'; }
    else if (avg >= 10) { bg = '#fffbeb'; color = '#b45309'; }
    else                { bg = '#fee2e2'; color = '#dc2626'; }

    cell.style.background = bg;
    cell.innerHTML =
        '<span style="font-size:.8125rem;font-weight:800;color:' + color + ';">' + avgFmt + '</span>' +
        '<span style="font-size:.6rem;color:' + color + ';opacity:.75;">' + nbNoted + '/' + totalSubjects + ' mat.</span>';
}

// ── Compteur de progression ───────────────────────────────────────────────
function updateProgress() {
    let filled = 0;
    document.querySelectorAll('.note-input').forEach(inp => {
        const subId   = inp.dataset.subject;
        const td      = inp.closest('td');
        const hidden  = td ? td.querySelector('.absence-type-input') : null;
        const absType = hidden ? hidden.value : '';
        if (absType === 'justified' || absType === 'unjustified' || inp.value !== '') filled++;
    });
    const el = document.getElementById('progressCount');
    if (el) el.textContent = filled;
}

// ── Tout absent (type = 'justified' ou 'unjustified') ─────────────────────
function fillAllAbsent(absType) {
    const label = absType === 'justified' ? 'Absent Justifié (AJ)' : 'Absent Non Justifié (ANJ = 0)';
    if (!confirm('Marquer tous les élèves comme ' + label + ' pour toutes les matières ?')) return;
    document.querySelectorAll('.abs-btn').forEach(btn => {
        if (btn.classList.contains(absType === 'justified' ? 'abs-btn-aj' : 'abs-btn-anj')) {
            // Forcer l'activation (réinitialise d'abord le hidden pour éviter le toggle-off)
            const hidden = btn.closest('td').querySelector('.absence-type-input');
            if (hidden) hidden.value = '';
            setAbsence(btn, absType);
        }
    });
}

// ── Init au chargement ────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    // Recalculer toutes les moyennes des notes déjà saisies
    const ids = [...new Set([...document.querySelectorAll('.note-input')].map(i => i.dataset.student))];
    ids.forEach(id => updateRowAverage(id));

    // Coloriser les notes existantes + écouter les modifications
    document.querySelectorAll('.note-input').forEach(inp => {
        if (inp.value !== '' && !inp.disabled) validateNote(inp);
        inp.addEventListener('input', () => {
            validateNote(inp);
            updateRowAverage(inp.dataset.student);
            updateProgress();
        });
    });

    updateProgress();
});
</script>

@endsection
