@extends('layouts.app')
@section('title', 'Bulletins scolaires')
@section('page-title', 'Bulletins')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.75rem;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(99,102,241,.35);">
            <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Bulletins scolaires</h1>
            <p style="font-size:.8rem;color:#64748b;margin:0;">Génération des bulletins PDF par séquence et par trimestre</p>
        </div>
    </div>
    <a href="{{ route('grades.index') }}"
        style="display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#64748b;text-decoration:none;"
        onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
        <svg style="width:.8rem;height:.8rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Compositions
    </a>
</div>

@if($sequences->isEmpty())
    <div style="text-align:center;padding:4rem 2rem;background:#fff;border-radius:1.25rem;border:1.5px dashed #e2e8f0;">
        <div style="width:4rem;height:4rem;border-radius:1.25rem;background:linear-gradient(135deg,#eef2ff,#e0e7ff);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <svg style="width:2rem;height:2rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <h3 style="font-size:1rem;font-weight:700;color:#1e293b;margin-bottom:.5rem;">Aucune séquence disponible</h3>
        <p style="font-size:.85rem;color:#94a3b8;margin-bottom:1.5rem;">Ouvrez et saisissez les notes d'une séquence pour générer les bulletins.</p>
        <a href="{{ route('sequences.index') }}"
            style="display:inline-flex;align-items:center;gap:.5rem;padding:.6rem 1.25rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:.75rem;font-size:.875rem;font-weight:700;color:#fff;text-decoration:none;">
            Gérer les séquences
        </a>
    </div>
@else

    {{-- ══════ SECTION BULLETINS DE SÉQUENCE ══════ --}}
    <div style="margin-bottom:2.5rem;">
        <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:1rem;">
            <div style="width:2rem;height:2rem;border-radius:.5rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;">
                <svg style="width:1rem;height:1rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            </div>
            <h2 style="font-size:.9375rem;font-weight:800;color:#0f172a;margin:0;">Bulletins par séquence</h2>
        </div>

        @php
            $byLevel = $sequences->groupBy(fn($s) => $s->sequenceSetting->educationLevel->id);
        @endphp

        @foreach($byLevel as $levelId => $levelSeqs)
            @php
                $level    = $levelSeqs->first()->sequenceSetting->educationLevel;
                $levelCls = $classrooms->where('education_level_id', $level->id);
            @endphp

            <div style="margin-bottom:2rem;">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.75rem;">
                    <div style="width:1.5rem;height:1.5rem;border-radius:.375rem;background:#eef2ff;display:flex;align-items:center;justify-content:center;">
                        <svg style="width:.75rem;height:.75rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 style="font-size:.875rem;font-weight:700;color:#334155;margin:0;">{{ $level->name }}</h3>
                </div>

                @foreach($levelSeqs as $seq)
                    @php
                        $isOpen   = $seq->is_open;
                        $hdrBg    = $isOpen ? 'linear-gradient(135deg,#f0fdf4,#dcfce7)' : '#f8fafc';
                        $hdrBord  = $isOpen ? '#86efac' : '#e2e8f0';
                    @endphp
                    <div style="margin-bottom:.875rem;border:1.5px solid {{ $hdrBord }};border-radius:1rem;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.04);">

                        {{-- Header séquence --}}
                        <div style="display:flex;align-items:center;gap:.875rem;padding:.75rem 1.25rem;background:{{ $hdrBg }};border-bottom:1px solid {{ $hdrBord }};flex-wrap:wrap;">
                            <div style="display:flex;align-items:center;gap:.5rem;flex:1;min-width:0;">
                                @if($isOpen)
                                    <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .65rem;border-radius:9999px;background:#10b981;color:#fff;font-size:.68rem;font-weight:800;flex-shrink:0;">
                                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#fff;animation:pulse 1.5s infinite;display:inline-block;"></span>
                                        EN COURS
                                    </span>
                                @else
                                    <span style="display:inline-flex;align-items:center;padding:.2rem .65rem;border-radius:9999px;background:#f1f5f9;color:#64748b;font-size:.68rem;font-weight:800;flex-shrink:0;">
                                        TERMINÉE
                                    </span>
                                @endif
                                <span style="font-size:.875rem;font-weight:800;color:#0f172a;">{{ $seq->label }}</span>
                                @if($seq->start_date || $seq->end_date)
                                    <span style="font-size:.72rem;color:#64748b;">
                                        @if($seq->start_date)du {{ $seq->start_date->format('d/m/Y') }}@endif
                                        @if($seq->end_date) au {{ $seq->end_date->format('d/m/Y') }}@endif
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Grille des classes --}}
                        @if($levelCls->isEmpty())
                            <div style="padding:1rem;background:#fff;text-align:center;">
                                <p style="font-size:.8rem;color:#94a3b8;margin:0;">Aucune classe active pour ce niveau.</p>
                            </div>
                        @else
                            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:.625rem;padding:.875rem 1rem;background:#fff;">
                                @foreach($levelCls as $cls)
                                    <div style="display:flex;flex-direction:column;gap:.5rem;padding:.875rem 1rem;background:#fafbff;border:1.5px solid #e2e8f0;border-radius:.875rem;">
                                        {{-- Info classe --}}
                                        <div style="display:flex;align-items:center;justify-content:space-between;">
                                            <div style="display:flex;align-items:center;gap:.5rem;">
                                                <div style="width:1.75rem;height:1.75rem;border-radius:.5rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;">
                                                    <svg style="width:.8rem;height:.8rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                                                </div>
                                                <div>
                                                    <div style="font-size:.8125rem;font-weight:800;color:#0f172a;">{{ $cls->name }}</div>
                                                    <div style="font-size:.7rem;color:#64748b;">{{ $cls->students_count }} élève(s)</div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Bouton PDF Classe --}}
                                        <a href="{{ route('bulletins.pdf.classroom', [$seq, $cls]) }}"
                                            target="_blank"
                                            style="display:inline-flex;align-items:center;justify-content:center;gap:.4rem;padding:.45rem .75rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:.625rem;font-size:.75rem;font-weight:700;color:#fff;text-decoration:none;box-shadow:0 2px 6px rgba(99,102,241,.3);"
                                            onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
                                            <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            PDF Classe ({{ $cls->students_count }} élèves)
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    {{-- ══════ SECTION BULLETINS TRIMESTRIELS ══════ --}}
    @if(count($settingsWithTrimestres) > 0)
    <div style="margin-bottom:2rem;">
        <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:1rem;">
            <div style="width:2rem;height:2rem;border-radius:.5rem;background:linear-gradient(135deg,#f59e0b,#fbbf24);display:flex;align-items:center;justify-content:center;">
                <svg style="width:1rem;height:1rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <h2 style="font-size:.9375rem;font-weight:800;color:#0f172a;margin:0;">Bulletins trimestriels</h2>
            <span style="font-size:.72rem;color:#64748b;padding:.2rem .625rem;background:#fffbeb;border:1px solid #fde68a;border-radius:.5rem;font-weight:600;">Synthèse de 2 séquences</span>
        </div>

        @foreach($settingsWithTrimestres as $stGroup)
            @php
                $setting    = $stGroup['setting'];
                $levelId    = $setting->education_level_id;
                $levelCls   = $classrooms->where('education_level_id', $levelId);
            @endphp
            <div style="margin-bottom:1.5rem;border:1.5px solid #fde68a;border-radius:1rem;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.04);">
                <div style="padding:.75rem 1.25rem;background:linear-gradient(135deg,#fffbeb,#fef3c7);border-bottom:1px solid #fde68a;display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
                    <span style="font-size:.875rem;font-weight:800;color:#0f172a;">{{ $setting->educationLevel->name }}</span>
                    <span style="font-size:.75rem;color:#b45309;">{{ $setting->academic_year }}</span>
                    <span style="font-size:.72rem;color:#b45309;">{{ count($stGroup['trimestres']) }} trimestre(s) disponible(s)</span>
                </div>

                <div style="padding:.875rem 1rem;background:#fff;">
                    @foreach($stGroup['trimestres'] as $trim)
                        <div style="margin-bottom:.875rem;">
                            <div style="font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">
                                {{ $trim['label'] }}
                                <span style="font-weight:400;color:#94a3b8;font-size:.72rem;">
                                    ({{ $trim['seq1']->label }} + {{ $trim['seq2']->label }})
                                </span>
                            </div>

                            @if($levelCls->isEmpty())
                                <p style="font-size:.8rem;color:#94a3b8;">Aucune classe active pour ce niveau.</p>
                            @else
                                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:.5rem;">
                                    @foreach($levelCls as $cls)
                                        <a href="{{ route('bulletins.pdf.trimestre', [$setting, $trim['num'], $cls]) }}"
                                            target="_blank"
                                            style="display:flex;align-items:center;justify-content:space-between;padding:.625rem .875rem;background:#fffbeb;border:1.5px solid #fde68a;border-radius:.75rem;text-decoration:none;transition:all .15s;"
                                            onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 12px rgba(245,158,11,.15)'"
                                            onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                                            <div>
                                                <div style="font-size:.8rem;font-weight:700;color:#0f172a;">{{ $cls->name }}</div>
                                                <div style="font-size:.68rem;color:#92400e;">{{ $cls->students_count }} élève(s)</div>
                                            </div>
                                            <div style="display:flex;align-items:center;gap:.3rem;padding:.3rem .6rem;background:linear-gradient(135deg,#f59e0b,#fbbf24);border-radius:.5rem;">
                                                <svg style="width:.65rem;height:.65rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <span style="font-size:.7rem;font-weight:800;color:#fff;">PDF</span>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    @endif

@endif

<style>
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.3} }
</style>

@endsection
