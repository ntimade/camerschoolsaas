@extends('layouts.app')
@section('title', 'Suivi financier')
@section('page-title', 'Suivi financier')

@section('content')
<style>
.progress-bar { height: 8px; border-radius: 999px; background: #e2e8f0; overflow: hidden; }
.progress-fill { height: 100%; border-radius: 999px; transition: width .4s; }
</style>

{{-- Header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(16,185,129,.35);">
            <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </div>
        <div>
            <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .15rem;">Suivi financier</h1>
            <p style="font-size:.8rem;color:#64748b;margin:0;">Année académique <strong style="color:#10b981;">{{ $year }}</strong></p>
        </div>
    </div>
    <a href="{{ route('fee-settings.index') }}"
        style="display:inline-flex;align-items:center;gap:.375rem;padding:.45rem .875rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8rem;font-weight:600;color:#64748b;text-decoration:none;"
        onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
        <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
        Paramétrage des frais
    </a>
</div>

@if(session('status'))
    <div style="display:flex;align-items:center;gap:.625rem;padding:.75rem 1rem;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.875rem;margin-bottom:1.25rem;">
        <svg style="width:1rem;height:1rem;color:#16a34a;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span style="font-size:.8125rem;color:#15803d;font-weight:500;">{{ session('status') }}</span>
    </div>
@endif

{{-- Cards de synthèse --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:1.5rem;">
    {{-- Taux recouvrement --}}
    <div style="background:#fff;border-radius:1rem;border:1px solid #e2e8f0;padding:1.25rem;display:flex;align-items:center;gap:.875rem;">
        <div style="width:2.75rem;height:2.75rem;border-radius:.75rem;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg style="width:1.2rem;height:1.2rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p style="font-size:1.75rem;font-weight:800;color:#0f172a;margin:0;line-height:1;">{{ $globalRecoveryRate }}%</p>
            <p style="font-size:.7rem;color:#94a3b8;margin:.1rem 0 0;font-weight:600;">Taux recouvrement</p>
        </div>
    </div>
    {{-- Inscriptions --}}
    <div style="background:#fff;border-radius:1rem;border:1px solid #e2e8f0;padding:1.25rem;">
        <p style="font-size:.7rem;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin:0 0 .5rem;">Inscriptions</p>
        <p style="font-size:1rem;font-weight:800;color:#10b981;margin:0;">{{ number_format($totalInscriptionPaid, 0, ',', ' ') }} FCFA</p>
        <p style="font-size:.75rem;color:#94a3b8;margin:.15rem 0 .5rem;">/ {{ number_format($totalInscriptionExpected, 0, ',', ' ') }} FCFA attendu</p>
        <div class="progress-bar"><div class="progress-fill" style="width:{{ $totalInscriptionExpected > 0 ? min(100, round($totalInscriptionPaid/$totalInscriptionExpected*100)) : 0 }}%;background:#10b981;"></div></div>
    </div>
    {{-- Pension --}}
    <div style="background:#fff;border-radius:1rem;border:1px solid #e2e8f0;padding:1.25rem;">
        <p style="font-size:.7rem;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin:0 0 .5rem;">Pension</p>
        <p style="font-size:1rem;font-weight:800;color:#6366f1;margin:0;">{{ number_format($totalPensionPaid, 0, ',', ' ') }} FCFA</p>
        <p style="font-size:.75rem;color:#94a3b8;margin:.15rem 0 .5rem;">/ {{ number_format($totalPensionExpected, 0, ',', ' ') }} FCFA attendu</p>
        <div class="progress-bar"><div class="progress-fill" style="width:{{ $totalPensionExpected > 0 ? min(100, round($totalPensionPaid/$totalPensionExpected*100)) : 0 }}%;background:#6366f1;"></div></div>
    </div>
    {{-- Total encaissé --}}
    <div style="background:#fff;border-radius:1rem;border:1px solid #e2e8f0;padding:1.25rem;display:flex;align-items:center;gap:.875rem;">
        <div style="width:2.75rem;height:2.75rem;border-radius:.75rem;background:linear-gradient(135deg,#f59e0b,#fbbf24);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg style="width:1.2rem;height:1.2rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p style="font-size:1rem;font-weight:800;color:#0f172a;margin:0;line-height:1.2;">{{ number_format($totalInscriptionPaid + $totalPensionPaid, 0, ',', ' ') }}</p>
            <p style="font-size:.7rem;color:#94a3b8;margin:.1rem 0 0;font-weight:600;">Total encaissé (FCFA)</p>
        </div>
    </div>
</div>

{{-- Filtres --}}
<div style="background:#fff;border-radius:1rem;border:1px solid #e2e8f0;padding:1rem 1.25rem;margin-bottom:1.25rem;">
    <form method="GET" action="{{ route('payments.dashboard') }}" style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
        <select name="year" style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.625rem;font-size:.8rem;font-weight:600;color:#374151;outline:none;background:#fff;cursor:pointer;" onchange="this.form.submit()">
            @foreach($years as $y)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
        <select name="level_id" style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.625rem;font-size:.8rem;font-weight:600;color:#374151;outline:none;background:#fff;cursor:pointer;" onchange="this.form.submit()">
            <option value="">Tous les niveaux</option>
            @foreach($levels as $level)
                <option value="{{ $level->id }}" {{ $levelId == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
            @endforeach
        </select>
        <select name="class_id" style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.625rem;font-size:.8rem;font-weight:600;color:#374151;outline:none;background:#fff;cursor:pointer;" onchange="this.form.submit()">
            <option value="">Toutes les classes</option>
            @foreach($classrooms as $cls)
                <option value="{{ $cls->id }}" {{ $classId == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
            @endforeach
        </select>
        <select name="status" style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.625rem;font-size:.8rem;font-weight:600;color:#374151;outline:none;background:#fff;cursor:pointer;" onchange="this.form.submit()">
            <option value="">Tous les statuts</option>
            <option value="paid_all" {{ $statusFilter == 'paid_all' ? 'selected' : '' }}>Tout payé</option>
            <option value="partial" {{ $statusFilter == 'partial' ? 'selected' : '' }}>Paiement partiel</option>
            <option value="late" {{ $statusFilter == 'late' ? 'selected' : '' }}>En retard</option>
            <option value="none" {{ $statusFilter == 'none' ? 'selected' : '' }}>Aucun paiement</option>
        </select>
        @if($levelId || $classId || $statusFilter)
        <a href="{{ route('payments.dashboard', ['year' => $year]) }}" style="font-size:.8rem;color:#94a3b8;text-decoration:none;display:inline-flex;align-items:center;gap:.25rem;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='#94a3b8'">
            <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            Effacer filtres
        </a>
        @endif
    </form>
</div>

{{-- Tableau élèves --}}
<div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);overflow:hidden;">
    @if(count($studentsData) === 0)
        <div style="padding:4rem 2rem;text-align:center;">
            <p style="font-size:.9375rem;font-weight:700;color:#1e293b;margin:0 0 .4rem;">Aucun élève trouvé</p>
            <p style="font-size:.8125rem;color:#94a3b8;margin:0;">Modifiez les filtres ou ajoutez des élèves.</p>
        </div>
    @else
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr 2fr .8fr;gap:0;padding:.75rem 1.5rem;background:#f8fafc;border-bottom:1px solid #f1f5f9;">
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Élève</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Inscription</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Pension</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Progression</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;text-align:right;">Action</span>
        </div>
        @foreach($studentsData as $d)
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr 2fr .8fr;gap:0;padding:.875rem 1.5rem;border-top:1px solid #f1f5f9;align-items:center;"
            onmouseover="this.style.background='rgba(16,185,129,.03)'" onmouseout="this.style.background='transparent'">
            {{-- Élève --}}
            <div style="display:flex;align-items:center;gap:.75rem;">
                @if($d['student']->photo_url)
                    <img src="{{ $d['student']->photo_url }}" style="width:2.25rem;height:2.25rem;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid #d1fae5;">
                @else
                    <div style="width:2.25rem;height:2.25rem;border-radius:50%;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <span style="font-size:.75rem;font-weight:800;color:#fff;">{{ strtoupper(substr($d['student']->first_name,0,1).substr($d['student']->last_name,0,1)) }}</span>
                    </div>
                @endif
                <div>
                    <p style="font-size:.875rem;font-weight:700;color:#0f172a;margin:0;">{{ $d['student']->full_name }}</p>
                    <p style="font-size:.72rem;color:#94a3b8;margin:0;">{{ $d['student']->classroom?->name ?? '—' }}</p>
                </div>
            </div>
            {{-- Inscription --}}
            <div>
                @if($d['insc_expected'] <= 0)
                    <span style="font-size:.75rem;color:#cbd5e1;">—</span>
                @elseif($d['insc_done'])
                    <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .6rem;background:#f0fdf4;border-radius:999px;font-size:.72rem;font-weight:700;color:#15803d;">
                        <svg style="width:.6rem;height:.6rem;" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Payé
                    </span>
                @else
                    <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .6rem;background:#fff5f5;border-radius:999px;font-size:.72rem;font-weight:700;color:#dc2626;">
                        <svg style="width:.6rem;height:.6rem;" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>Non payé
                    </span>
                @endif
            </div>
            {{-- Pension montant --}}
            <div>
                @if($d['pension_expected'] <= 0)
                    <span style="font-size:.75rem;color:#cbd5e1;">—</span>
                @else
                    <p style="font-size:.8rem;font-weight:700;color:#6366f1;margin:0;">{{ number_format($d['pension_paid'], 0, ',', ' ') }}</p>
                    <p style="font-size:.7rem;color:#94a3b8;margin:0;">/ {{ number_format($d['pension_expected'], 0, ',', ' ') }} FCFA</p>
                @endif
            </div>
            {{-- Progression --}}
            <div>
                @if($d['pension_expected'] > 0)
                    <div style="display:flex;align-items:center;gap:.5rem;">
                        <div class="progress-bar" style="flex:1;">
                            <div class="progress-fill" style="width:{{ $d['pension_pct'] }}%;background:{{ $d['pension_pct'] >= 100 ? '#10b981' : ($d['late_count'] > 0 ? '#ef4444' : '#6366f1') }};"></div>
                        </div>
                        <span style="font-size:.72rem;font-weight:700;color:{{ $d['pension_pct'] >= 100 ? '#10b981' : '#64748b' }};min-width:2.5rem;text-align:right;">{{ $d['pension_pct'] }}%</span>
                    </div>
                    @if($d['late_count'] > 0)
                        <p style="font-size:.68rem;color:#ef4444;font-weight:600;margin:.2rem 0 0;">{{ $d['late_count'] }} tranche(s) en retard</p>
                    @endif
                @else
                    <span style="font-size:.75rem;color:#cbd5e1;">—</span>
                @endif
            </div>
            {{-- Action --}}
            <div style="text-align:right;">
                <a href="{{ route('payments.student', $d['student']) }}"
                    style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .7rem;background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#16a34a;text-decoration:none;"
                    onmouseover="this.style.background='#dcfce7'" onmouseout="this.style.background='#f0fdf4'">
                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Payer
                </a>
            </div>
        </div>
        @endforeach
        <div style="padding:.75rem 1.5rem;background:#f8fafc;border-top:1px solid #f1f5f9;">
            <p style="font-size:.75rem;color:#94a3b8;margin:0;">{{ count($studentsData) }} élève(s) affiché(s)</p>
        </div>
    @endif
</div>

@endsection