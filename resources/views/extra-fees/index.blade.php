@extends('layouts.app')
@section('title', 'Autres frais')
@section('page-title', 'Autres frais')

@section('content')
<div style="max-width:900px;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;gap:1rem;flex-wrap:wrap;">
        <div>
            <h1 style="font-size:1.375rem;font-weight:800;color:#0f172a;margin:0 0 .25rem;">Autres frais paramétrables</h1>
            <p style="font-size:.875rem;color:#64748b;margin:0;">Fournitures, tenue scolaire, transport, cantine…</p>
        </div>
        <a href="{{ route('extra-fees.create') }}" style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.125rem;background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:.875rem;color:#fff;font-size:.875rem;font-weight:700;text-decoration:none;box-shadow:0 2px 8px rgba(245,158,11,.3);">
            <svg style="width:.85rem;height:.85rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Ajouter un frais
        </a>
    </div>

    @if(session('status'))
    <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:.75rem;padding:.875rem 1rem;margin-bottom:1.25rem;font-size:.875rem;color:#92400e;font-weight:500;">{{ session('status') }}</div>
    @endif

    @php
        $schoolMonths = $org->schoolYearMonthsCount();
        $monthNames   = ['1'=>'Jan','2'=>'Fév','3'=>'Mar','4'=>'Avr','5'=>'Mai','6'=>'Juin',
                         '7'=>'Juil','8'=>'Août','9'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Déc'];
        $startLabel   = $monthNames[(string)($org->school_year_start_month ?? 9)];
        $endLabel     = $monthNames[(string)($org->school_year_end_month   ?? 6)];
    @endphp

    {{-- Info durée année scolaire --}}
    <div style="display:flex;align-items:center;gap:.625rem;padding:.65rem 1rem;background:#eff6ff;border:1px solid #bfdbfe;border-radius:.875rem;margin-bottom:1.25rem;">
        <svg style="width:.9rem;height:.9rem;color:#2563eb;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span style="font-size:.8rem;color:#1e40af;font-weight:500;">
            Année scolaire : <strong>{{ $startLabel }} → {{ $endLabel }}</strong> · <strong>{{ $schoolMonths }} mois</strong>
            — Les frais mensuels affichent le total annuel calculé automatiquement.
            <a href="{{ route('org.settings') }}" style="color:#2563eb;font-weight:700;text-decoration:underline;">Modifier</a>
        </span>
    </div>

    @if($feeTypes->isEmpty())
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;padding:3rem;text-align:center;">
        <div style="width:3.5rem;height:3.5rem;background:#fef3c7;border-radius:1rem;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <svg style="width:1.5rem;height:1.5rem;color:#f59e0b;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p style="font-size:1rem;font-weight:700;color:#0f172a;margin:0 0 .5rem;">Aucun frais configuré</p>
        <p style="font-size:.875rem;color:#64748b;margin:0 0 1.5rem;">Ajoutez des frais comme les fournitures, la tenue ou le transport.</p>
        <a href="{{ route('extra-fees.create') }}" style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:.875rem;color:#fff;font-size:.875rem;font-weight:700;text-decoration:none;">Ajouter le premier frais</a>
    </div>
    @else
    @php $grouped = $feeTypes->groupBy(fn($f) => $f->education_level_id ? ($f->educationLevel?->name ?? 'Sans niveau') : 'Tous les niveaux'); @endphp

    @foreach($grouped as $levelName => $types)
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;margin-bottom:1.25rem;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);">
        <div style="padding:.875rem 1.25rem;background:linear-gradient(135deg,#fffbeb,#fef3c7);border-bottom:1px solid #fde68a;display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:.9rem;font-weight:700;color:#92400e;">{{ $levelName }}</span>
            <span style="font-size:.75rem;color:#b45309;background:#fef3c7;padding:.2rem .625rem;border-radius:999px;font-weight:600;">{{ $types->count() }} frais</span>
        </div>
        @foreach($types as $type)
        <div style="display:grid;grid-template-columns:auto 1fr auto auto auto;gap:1rem;align-items:center;padding:.875rem 1.25rem;border-bottom:1px solid #f8fafc;">
            <div style="width:2.25rem;height:2.25rem;background:{{ $type->is_active ? '#fffbeb' : '#f1f5f9' }};border-radius:.625rem;border:1.5px solid {{ $type->is_active ? '#fde68a' : '#e2e8f0' }};display:flex;align-items:center;justify-content:center;font-weight:800;color:{{ $type->is_active ? '#f59e0b' : '#94a3b8' }};">
                {{ mb_strtoupper(mb_substr($type->label, 0, 1)) }}
            </div>
            <div>
                <p style="font-size:.9rem;font-weight:700;color:#0f172a;margin:0 0 .2rem;">{{ $type->label }}</p>
                <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                    @if(!$type->is_active)<span style="font-size:.7rem;font-weight:600;background:#f1f5f9;color:#64748b;padding:.15rem .5rem;border-radius:999px;">Inactif</span>@endif
                    {{-- Badge fréquence --}}
                    <span style="font-size:.7rem;font-weight:700;padding:.15rem .5rem;border-radius:999px;
                        background:{{ $type->frequency === 'monthly' ? '#eff6ff' : '#fef3c7' }};
                        color:{{ $type->frequency === 'monthly' ? '#1d4ed8' : '#92400e' }};">
                        {{ $type->frequency === 'monthly' ? '🗓️ Par mois' : '📅 Toute l\'année' }}
                    </span>
                    {{-- Badge obligatoire / facultatif --}}
                    <span style="font-size:.7rem;font-weight:700;padding:.15rem .5rem;border-radius:999px;
                        background:{{ $type->is_optional ? '#f1f5f9' : '#fef2f2' }};
                        color:{{ $type->is_optional ? '#64748b' : '#b91c1c' }};">
                        {{ $type->is_optional ? 'Facultatif' : '⚠ Obligatoire' }}
                    </span>
                    {{-- Badge paiement partiel --}}
                    <span style="font-size:.7rem;font-weight:600;background:{{ $type->is_payable_in_parts ? '#f0fdf4' : '#fef2f2' }};color:{{ $type->is_payable_in_parts ? '#15803d' : '#dc2626' }};padding:.15rem .5rem;border-radius:999px;">
                        {{ $type->is_payable_in_parts ? 'Paiement partiel OK' : 'Montant complet requis' }}
                    </span>
                </div>
            </div>
            <div style="text-align:right;">
                @if($type->frequency === 'monthly')
                    @php $totalAnnuel = $type->amount * $schoolMonths; @endphp
                    <p style="font-size:1rem;font-weight:800;color:#0f172a;margin:0;">{{ number_format($totalAnnuel, 0, ',', ' ') }}</p>
                    <p style="font-size:.68rem;color:#64748b;margin:.1rem 0 0;">{{ number_format($type->amount, 0, ',', ' ') }} FCFA × {{ $schoolMonths }} mois</p>
                @else
                    <p style="font-size:1rem;font-weight:800;color:#0f172a;margin:0;">{{ number_format($type->amount, 0, ',', ' ') }}</p>
                    <p style="font-size:.7rem;color:#94a3b8;margin:.1rem 0 0;">FCFA / an</p>
                @endif
            </div>
            <a href="{{ route('extra-fees.edit', $type) }}" style="padding:.4rem .875rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;font-size:.775rem;font-weight:600;color:#64748b;text-decoration:none;">Modifier</a>
            <form method="POST" action="{{ route('extra-fees.destroy', $type) }}" onsubmit="return confirm('Supprimer ce frais ?')">
                @csrf @method('DELETE')
                <button type="submit" style="padding:.4rem .875rem;background:#fff;border:1.5px solid #fca5a5;border-radius:.625rem;font-size:.775rem;font-weight:600;color:#ef4444;cursor:pointer;">Suppr.</button>
            </form>
        </div>
        @endforeach
    </div>
    @endforeach
    @endif
</div>
@endsection