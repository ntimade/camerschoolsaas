@extends('layouts.app')
@section('title', 'Paramétrage des frais')
@section('page-title', 'Frais scolaires')

@section('content')

<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(16,185,129,.35);">
            <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .15rem;">Paramétrage des frais</h1>
            <p style="font-size:.8rem;color:#64748b;margin:0;">Frais d'inscription et pension par niveau scolaire</p>
        </div>
    </div>
    <a href="{{ route('fee-settings.create') }}"
        style="display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#10b981,#34d399);border-radius:.875rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(16,185,129,.35);transition:all .15s;"
        onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(16,185,129,.45)'"
        onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(16,185,129,.35)'">
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Nouveau paramétrage
    </a>
</div>

@if(session('status'))
    <div style="display:flex;align-items:center;gap:.625rem;padding:.75rem 1rem;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.875rem;margin-bottom:1.25rem;">
        <svg style="width:1rem;height:1rem;color:#16a34a;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span style="font-size:.8125rem;color:#15803d;font-weight:500;">{{ session('status') }}</span>
    </div>
@endif

@foreach($levels as $level)
    @if($level->feeSettings->isNotEmpty())
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);margin-bottom:1.25rem;overflow:hidden;">
        <div style="padding:.875rem 1.5rem;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-bottom:1px solid #d1fae5;display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:.625rem;">
                <div style="width:2rem;height:2rem;border-radius:.5rem;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;">
                    <svg style="width:.9rem;height:.9rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <span style="font-size:.9375rem;font-weight:800;color:#0f172a;">{{ $level->name }}</span>
            </div>
        </div>
        @foreach($level->feeSettings as $setting)
        <div style="padding:1rem 1.5rem;border-top:1px solid #f0fdf4;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
            <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.25rem .75rem;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:999px;font-size:.75rem;font-weight:700;color:#065f46;">
                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                {{ $setting->academic_year }}
            </span>
            <div style="flex:1;display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:.75rem;">
                <div style="background:#f8fafc;border-radius:.625rem;padding:.625rem .875rem;">
                    <p style="font-size:.7rem;color:#94a3b8;font-weight:600;margin:0 0 .2rem;text-transform:uppercase;letter-spacing:.05em;">Inscription</p>
                    <p style="font-size:.9375rem;font-weight:800;color:#10b981;margin:0;">{{ number_format($setting->inscription_fee, 0, ',', ' ') }} FCFA</p>
                </div>
                <div style="background:#f8fafc;border-radius:.625rem;padding:.625rem .875rem;">
                    <p style="font-size:.7rem;color:#94a3b8;font-weight:600;margin:0 0 .2rem;text-transform:uppercase;letter-spacing:.05em;">Pension totale</p>
                    <p style="font-size:.9375rem;font-weight:800;color:#6366f1;margin:0;">{{ number_format($setting->pension_total, 0, ',', ' ') }} FCFA</p>
                </div>
                <div style="background:#f8fafc;border-radius:.625rem;padding:.625rem .875rem;">
                    <p style="font-size:.7rem;color:#94a3b8;font-weight:600;margin:0 0 .2rem;text-transform:uppercase;letter-spacing:.05em;">Tranches</p>
                    <div style="display:flex;gap:.3rem;flex-wrap:wrap;margin-top:.2rem;">
                        @foreach($setting->tranches as $t)
                        <span style="display:inline-flex;align-items:center;padding:.15rem .5rem;background:#eef2ff;border-radius:.375rem;font-size:.7rem;font-weight:700;color:#4f46e5;">{{ $t->percentage }}%</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @if($setting->is_active)
            <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .6rem;background:#f0fdf4;border-radius:999px;font-size:.7rem;font-weight:600;color:#15803d;"><span style="width:.4rem;height:.4rem;border-radius:50%;background:#22c55e;"></span>Actif</span>
            @else
            <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .6rem;background:#f8fafc;border-radius:999px;font-size:.7rem;font-weight:600;color:#94a3b8;"><span style="width:.4rem;height:.4rem;border-radius:50%;background:#cbd5e1;"></span>Inactif</span>
            @endif
            <div style="display:flex;gap:.3rem;">
                <a href="{{ route('fee-settings.edit', $setting) }}"
                    style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .7rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#64748b;text-decoration:none;"
                    onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Modifier
                </a>
                <form action="{{ route('fee-settings.destroy', $setting) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce paramétrage ? Les paiements enregistrés ne seront pas perdus.');">
                    @csrf @method('DELETE')
                    <button type="submit" style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .7rem;background:#fff5f5;border:1.5px solid #fecaca;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#dc2626;cursor:pointer;"
                        onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fff5f5'">
                        <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Suppr.
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif
@endforeach

@if($levels->every(fn($l) => $l->feeSettings->isEmpty()))
<div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;padding:4rem 2rem;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;">
    <div style="width:4rem;height:4rem;border-radius:1.25rem;background:linear-gradient(135deg,#f0fdf4,#dcfce7);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;border:2px dashed #86efac;">
        <svg style="width:1.75rem;height:1.75rem;color:#10b981;" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    </div>
    <p style="font-size:.9375rem;font-weight:700;color:#1e293b;margin:0 0 .4rem;">Aucun paramétrage configuré</p>
    <p style="font-size:.8125rem;color:#94a3b8;margin:0 0 1.5rem;max-width:22rem;">Configurez les frais d'inscription et de pension pour chaque niveau scolaire.</p>
    <a href="{{ route('fee-settings.create') }}" style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#10b981,#34d399);border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(16,185,129,.3);">
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Créer un paramétrage
    </a>
</div>
@endif

@endsection