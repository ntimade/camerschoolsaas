@extends('layouts.app')
@section('title', 'Compositions')
@section('page-title', 'Compositions')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.75rem;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#f59e0b,#fbbf24);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(245,158,11,.35);">
            <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
            <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Saisie des notes</h1>
            <p style="font-size:.8rem;color:#64748b;margin:0;">Séquences ouvertes et terminées — saisie et correction des notes</p>
        </div>
    </div>
    <a href="{{ route('sequences.index') }}"
        style="display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#64748b;text-decoration:none;"
        onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
        <svg style="width:.8rem;height:.8rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
        Gérer les séquences
    </a>
</div>

@if(session('error'))
    <div style="display:flex;align-items:center;gap:.625rem;padding:.875rem 1rem;background:#fef2f2;border:1px solid #fecaca;border-radius:.875rem;margin-bottom:1.25rem;">
        <svg style="width:1rem;height:1rem;color:#dc2626;flex-shrink:0;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
        <span style="font-size:.8125rem;font-weight:600;color:#991b1b;">{{ session('error') }}</span>
    </div>
@endif

@if($sequences->isEmpty())
    <div style="text-align:center;padding:4rem 2rem;background:#fff;border-radius:1.25rem;border:1.5px dashed #e2e8f0;">
        <div style="width:4rem;height:4rem;border-radius:1.25rem;background:linear-gradient(135deg,#fffbeb,#fef3c7);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <svg style="width:2rem;height:2rem;color:#f59e0b;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <h3 style="font-size:1rem;font-weight:700;color:#1e293b;margin-bottom:.5rem;">Aucune séquence lancée</h3>
        <p style="font-size:.85rem;color:#94a3b8;margin-bottom:1.5rem;">Ouvrez une séquence dans le paramétrage pour démarrer la saisie des notes.</p>
        <a href="{{ route('sequences.index') }}"
            style="display:inline-flex;align-items:center;gap:.5rem;padding:.6rem 1.25rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:.75rem;font-size:.875rem;font-weight:700;color:#fff;text-decoration:none;">
            Ouvrir une séquence
        </a>
    </div>
@else
    @php
        // Grouper les séquences par niveau (education_level_id)
        $byLevel = $sequences->groupBy(fn($s) => $s->sequenceSetting->educationLevel->id);
    @endphp

    @foreach($byLevel as $levelId => $levelSeqs)
        @php
            $level    = $levelSeqs->first()->sequenceSetting->educationLevel;
            $levelCls = $classrooms->where('education_level_id', $level->id);
        @endphp

        <div style="margin-bottom:2.5rem;">

            {{-- Titre niveau --}}
            <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:.875rem;">
                <div style="width:2rem;height:2rem;border-radius:.5rem;background:#eef2ff;display:flex;align-items:center;justify-content:center;">
                    <svg style="width:1rem;height:1rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <h2 style="font-size:.9375rem;font-weight:800;color:#0f172a;margin:0;">{{ $level->name }}</h2>
            </div>

            {{-- Liste des séquences de ce niveau --}}
            @foreach($levelSeqs as $seq)
                @php
                    $isOpen   = $seq->is_open;
                    $hdrBg    = $isOpen ? 'linear-gradient(135deg,#f0fdf4,#dcfce7)' : '#f8fafc';
                    $hdrBord  = $isOpen ? '#86efac' : '#e2e8f0';
                    $bodyBord = $isOpen ? '#86efac' : '#e2e8f0';
                @endphp
                <div style="margin-bottom:1rem;border:1.5px solid {{ $bodyBord }};border-radius:1rem;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.04);">

                    {{-- Header séquence --}}
                    <div style="display:flex;align-items:center;gap:.875rem;padding:.875rem 1.25rem;background:{{ $hdrBg }};border-bottom:1px solid {{ $hdrBord }};flex-wrap:wrap;">
                        <div style="display:flex;align-items:center;gap:.625rem;flex:1;min-width:0;flex-wrap:wrap;">
                            @if($isOpen)
                                <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .65rem;border-radius:9999px;background:#10b981;color:#fff;font-size:.68rem;font-weight:800;flex-shrink:0;">
                                    <span style="width:.4rem;height:.4rem;border-radius:50%;background:#fff;animation:pulse 1.5s infinite;display:inline-block;"></span>
                                    EN COURS
                                </span>
                            @else
                                <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .65rem;border-radius:9999px;background:#f1f5f9;color:#64748b;font-size:.68rem;font-weight:800;flex-shrink:0;">
                                    TERMINÉE
                                </span>
                            @endif
                            <span style="font-size:.9rem;font-weight:800;color:#0f172a;">{{ $seq->label }}</span>
                            @if($seq->start_date || $seq->end_date)
                                <span style="font-size:.75rem;color:#64748b;">
                                    @if($seq->start_date)Du {{ $seq->start_date->format('d/m/Y') }}@endif
                                    @if($seq->end_date) au {{ $seq->end_date->format('d/m/Y') }}@endif
                                </span>
                            @endif
                            @if(!$isOpen && $seq->closed_at)
                                <span style="font-size:.72rem;color:#94a3b8;">fermée le {{ $seq->closed_at->format('d/m/Y') }}</span>
                            @endif
                        </div>
                        <a href="{{ route('grades.recap', $seq) }}"
                            style="display:inline-flex;align-items:center;gap:.35rem;padding:.35rem .875rem;background:#fff;border:1.5px solid {{ $isOpen ? '#bbf7d0' : '#e2e8f0' }};border-radius:.625rem;font-size:.75rem;font-weight:700;color:{{ $isOpen ? '#16a34a' : '#64748b' }};text-decoration:none;flex-shrink:0;"
                            onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                            <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Récapitulatif
                        </a>
                    </div>

                    {{-- Grille des classes --}}
                    @if($levelCls->isEmpty())
                        <div style="padding:1rem 1.25rem;background:#fff;text-align:center;">
                            <p style="font-size:.8rem;color:#94a3b8;margin:0;">Aucune classe active pour ce niveau.</p>
                        </div>
                    @else
                        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:.625rem;padding:.875rem 1rem;background:#fff;">
                            @foreach($levelCls as $cls)
                                @php
                                    $cardBg   = $isOpen ? '#f0fdf4' : '#f8fafc';
                                    $cardBord = $isOpen ? '#bbf7d0' : '#e2e8f0';
                                    $btnTxt   = $isOpen ? 'Saisir les notes' : 'Corriger / Consulter';
                                    $btnColor = $isOpen ? '#15803d' : '#4f46e5';
                                @endphp
                                <a href="{{ route('grades.saisie', [$seq, $cls]) }}"
                                    style="display:flex;flex-direction:column;gap:.4rem;padding:.875rem 1rem;background:{{ $cardBg }};border:1.5px solid {{ $cardBord }};border-radius:.875rem;text-decoration:none;transition:all .15s;"
                                    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 12px rgba(0,0,0,.08)'"
                                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                                    <div style="display:flex;align-items:center;justify-content:space-between;">
                                        <div style="width:1.875rem;height:1.875rem;border-radius:.5rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;">
                                            <svg style="width:.85rem;height:.85rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                                        </div>
                                        <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                    <div style="font-size:.8125rem;font-weight:800;color:#0f172a;">{{ $cls->name }}</div>
                                    <div style="font-size:.72rem;color:#64748b;">{{ $cls->students_count }} élève(s)</div>
                                    <div style="font-size:.7rem;font-weight:700;color:{{ $btnColor }};">{{ $btnTxt }} →</div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach
@endif

<style>
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.3} }
</style>
@endsection
