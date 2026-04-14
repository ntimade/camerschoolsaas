@extends('layouts.app')
@section('title', 'Récapitulatif séquence')
@section('page-title', 'Récapitulatif')

@section('content')

<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.75rem;">
    <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(16,185,129,.35);">
        <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    </div>
    <div>
        <h1 style="font-size:1.2rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Récapitulatif — {{ $sequence->label }}</h1>
        <p style="font-size:.8rem;color:#64748b;margin:0;">
            <a href="{{ route('grades.index') }}" style="color:#94a3b8;text-decoration:none;">Compositions</a>
            <span style="margin:0 .3rem;color:#e2e8f0;">›</span>
            <span style="color:#10b981;font-weight:600;">{{ $sequence->label }}</span>
        </p>
    </div>
</div>

{{-- Infos séquence --}}
<div style="display:flex;align-items:center;gap:1rem;padding:.875rem 1.25rem;background:{{ $sequence->is_open ? '#f0fdf4' : '#f8fafc' }};border:1.5px solid {{ $sequence->is_open ? '#86efac' : '#e2e8f0' }};border-radius:1rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    @if($sequence->is_open)
        <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .7rem;border-radius:9999px;background:#10b981;color:#fff;font-size:.72rem;font-weight:800;">
            <span style="width:.4rem;height:.4rem;border-radius:50%;background:#fff;animation:pulse 1.5s infinite;display:inline-block;"></span>
            OUVERTE
        </span>
    @else
        <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .7rem;border-radius:9999px;background:#94a3b8;color:#fff;font-size:.72rem;font-weight:800;">TERMINÉE</span>
    @endif
    <span style="font-size:.875rem;font-weight:700;color:#0f172a;">{{ $sequence->sequenceSetting->educationLevel->name }}</span>
    @if($sequence->start_date || $sequence->end_date)
        <span style="font-size:.8rem;color:#64748b;">
            @if($sequence->start_date) Du {{ $sequence->start_date->format('d/m/Y') }} @endif
            @if($sequence->end_date) au {{ $sequence->end_date->format('d/m/Y') }} @endif
        </span>
    @endif
</div>

{{-- Tableau récap par classe --}}
@if($classrooms->isEmpty())
    <div style="text-align:center;padding:3rem;background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;">
        <p style="color:#94a3b8;font-size:.875rem;">Aucune classe pour ce niveau.</p>
    </div>
@else
    <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #e2e8f0;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.04);">
        <div style="padding:1rem 1.25rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:.875rem;font-weight:700;color:#0f172a;">Avancement de la saisie par classe</span>
            <span style="font-size:.8rem;color:#64748b;">{{ $classrooms->count() }} classe(s)</span>
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="padding:.75rem 1.25rem;text-align:left;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:1px solid #f1f5f9;">Classe</th>
                        <th style="padding:.75rem 1rem;text-align:center;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:1px solid #f1f5f9;">Élèves</th>
                        <th style="padding:.75rem 1rem;text-align:center;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:1px solid #f1f5f9;">Matières</th>
                        <th style="padding:.75rem 1rem;text-align:center;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:1px solid #f1f5f9;">Notes saisies</th>
                        <th style="padding:.75rem 1rem;text-align:left;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:1px solid #f1f5f9;">Progression</th>
                        <th style="padding:.75rem 1rem;text-align:right;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:1px solid #f1f5f9;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stats as $stat)
                        @php
                            $pct       = $stat['pct'];
                            $barColor  = $pct === 100 ? '#10b981' : ($pct >= 50 ? '#f59e0b' : '#6366f1');
                            $pctBg     = $pct === 100 ? '#dcfce7' : ($pct >= 50 ? '#fffbeb' : '#eef2ff');
                            $pctColor  = $pct === 100 ? '#15803d' : ($pct >= 50 ? '#b45309' : '#4f46e5');
                        @endphp
                        <tr style="border-bottom:1px solid #f9fafb;" onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background=''">
                            <td style="padding:.875rem 1.25rem;">
                                <div style="display:flex;align-items:center;gap:.625rem;">
                                    <div style="width:1.75rem;height:1.75rem;border-radius:.5rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;">
                                        <svg style="width:.8rem;height:.8rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                                    </div>
                                    <span style="font-size:.8125rem;font-weight:700;color:#0f172a;">{{ $stat['classroom']->name }}</span>
                                </div>
                            </td>
                            <td style="padding:.875rem 1rem;text-align:center;font-size:.8125rem;font-weight:600;color:#374151;">{{ $stat['nb_students'] }}</td>
                            <td style="padding:.875rem 1rem;text-align:center;font-size:.8125rem;font-weight:600;color:#374151;">{{ $stat['nb_subjects'] }}</td>
                            <td style="padding:.875rem 1rem;text-align:center;">
                                <span style="font-size:.8125rem;font-weight:700;color:#0f172a;">{{ $stat['grades_filled'] }}</span>
                                <span style="font-size:.72rem;color:#94a3b8;"> / {{ $stat['expected'] }}</span>
                            </td>
                            <td style="padding:.875rem 1rem;min-width:160px;">
                                <div style="display:flex;align-items:center;gap:.625rem;">
                                    <div style="flex:1;height:.45rem;background:#f1f5f9;border-radius:9999px;overflow:hidden;">
                                        <div style="height:100%;width:{{ $pct }}%;background:{{ $barColor }};border-radius:9999px;transition:width .4s;"></div>
                                    </div>
                                    <span style="font-size:.72rem;font-weight:800;padding:.15rem .45rem;border-radius:9999px;background:{{ $pctBg }};color:{{ $pctColor }};min-width:2.5rem;text-align:center;">{{ $pct }}%</span>
                                </div>
                            </td>
                            <td style="padding:.875rem 1rem;text-align:right;">
                                @if($sequence->is_open)
                                    <a href="{{ route('grades.saisie', [$sequence, $stat['classroom']]) }}"
                                        style="display:inline-flex;align-items:center;gap:.3rem;padding:.35rem .875rem;background:linear-gradient(135deg,#f59e0b,#fbbf24);border-radius:.5rem;font-size:.75rem;font-weight:700;color:#fff;text-decoration:none;box-shadow:0 1px 4px rgba(245,158,11,.3);"
                                        onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
                                        {{ $pct === 100 ? 'Modifier' : 'Saisir' }} →
                                    </a>
                                @else
                                    <a href="{{ route('grades.saisie', [$sequence, $stat['classroom']]) }}"
                                        style="display:inline-flex;align-items:center;gap:.3rem;padding:.35rem .875rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.75rem;font-weight:700;color:#64748b;text-decoration:none;">
                                        Consulter →
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<style>
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.3} }
</style>

@endsection
