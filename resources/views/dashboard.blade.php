@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
{{-- Welcome banner --}}
<div style="background:linear-gradient(135deg,#4f46e5 0%,#7c3aed 100%);border-radius:1rem;padding:1.5rem 2rem;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
    <div>
        <p style="font-size:.8rem;color:rgba(255,255,255,.7);margin:0 0 .25rem;font-weight:500;">Bienvenue,</p>
        <h1 style="font-size:1.375rem;font-weight:800;color:#fff;margin:0 0 .25rem;">{{ $user->name }}</h1>
        @if($user->establishment_code)
            <p style="font-size:.8rem;color:rgba(255,255,255,.7);margin:0;">
                Établissement ·
                <span style="font-family:monospace;color:#a5f3fc;font-weight:600;">{{ $user->establishment_code }}</span>
            </p>
        @endif
    </div>
    <div style="width:3.5rem;height:3.5rem;border-radius:1rem;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:1.375rem;font-weight:800;color:#fff;">
        {{ strtoupper(substr($user->name,0,2)) }}
    </div>
</div>

{{-- Abonnement --}}
@if($subscription)
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-header">
            <span class="card-title">Mon abonnement</span>
            <span class="badge badge-green">Actif</span>
        </div>
        <div style="padding:1.25rem 1.5rem;display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:1rem;">
            <div>
                <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin:0 0 .3rem;">Plan</p>
                <p style="font-size:.9375rem;font-weight:700;color:#0f172a;margin:0;">{{ $subscription->plan->name }}</p>
            </div>
            <div>
                <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin:0 0 .3rem;">Tarif mensuel</p>
                <p style="font-size:.9375rem;font-weight:700;color:#0f172a;margin:0;">{{ number_format($subscription->plan->price_monthly,0,',',' ') }} <span style="font-size:.75rem;color:#64748b;">FCFA</span></p>
            </div>
            @if($subscription->starts_at)
            <div>
                <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin:0 0 .3rem;">Depuis</p>
                <p style="font-size:.9375rem;font-weight:700;color:#0f172a;margin:0;">{{ $subscription->starts_at->format('d/m/Y') }}</p>
            </div>
            @endif
            @if($subscription->renews_at)
            <div>
                <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin:0 0 .3rem;">Renouvellement</p>
                <p style="font-size:.9375rem;font-weight:700;color:#0f172a;margin:0;">{{ $subscription->renews_at->format('d/m/Y') }}</p>
            </div>
            @endif
        </div>
    </div>
@else
    <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:.875rem;padding:1.25rem 1.5rem;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:.75rem;">
            <div style="width:2.5rem;height:2.5rem;border-radius:.625rem;background:#fef3c7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:1.25rem;height:1.25rem;color:#d97706;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <p style="font-size:.875rem;font-weight:600;color:#92400e;margin:0 0 .15rem;">Aucun abonnement actif</p>
                <p style="font-size:.8rem;color:#a16207;margin:0;">Souscrivez à un plan pour accéder à toutes les fonctionnalités.</p>
            </div>
        </div>
        <a href="{{ route('plans.index') }}" class="btn btn-primary btn-sm">Voir les plans</a>
    </div>
@endif

{{-- Actions rapides --}}
@if($user->organization_id)
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1rem;">
    <a href="{{ route('levels.index') }}" class="card" style="padding:1.25rem;text-decoration:none;transition:box-shadow .15s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(99,102,241,.12)'" onmouseout="this.style.boxShadow=''">
        <div style="width:2.5rem;height:2.5rem;border-radius:.625rem;background:#eef2ff;display:flex;align-items:center;justify-content:center;margin-bottom:.875rem;">
            <svg style="width:1.25rem;height:1.25rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2"/></svg>
        </div>
        <p style="font-size:.875rem;font-weight:700;color:#1e293b;margin:0 0 .2rem;">Niveaux</p>
        <p style="font-size:.75rem;color:#94a3b8;margin:0;">Configurer les niveaux</p>
    </a>

    <a href="{{ route('classrooms.index') }}" class="card" style="padding:1.25rem;text-decoration:none;transition:box-shadow .15s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(99,102,241,.12)'" onmouseout="this.style.boxShadow=''">
        <div style="width:2.5rem;height:2.5rem;border-radius:.625rem;background:#f0fdf4;display:flex;align-items:center;justify-content:center;margin-bottom:.875rem;">
            <svg style="width:1.25rem;height:1.25rem;color:#22c55e;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        </div>
        <p style="font-size:.875rem;font-weight:700;color:#1e293b;margin:0 0 .2rem;">Salles de classe</p>
        <p style="font-size:.75rem;color:#94a3b8;margin:0;">Gérer les salles</p>
    </a>

    <a href="{{ route('students.index') }}" class="card" style="padding:1.25rem;text-decoration:none;transition:box-shadow .15s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(99,102,241,.12)'" onmouseout="this.style.boxShadow=''">
        <div style="width:2.5rem;height:2.5rem;border-radius:.625rem;background:#fff7ed;display:flex;align-items:center;justify-content:center;margin-bottom:.875rem;">
            <svg style="width:1.25rem;height:1.25rem;color:#f97316;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/></svg>
        </div>
        <p style="font-size:.875rem;font-weight:700;color:#1e293b;margin:0 0 .2rem;">Élèves</p>
        <p style="font-size:.75rem;color:#94a3b8;margin:0;">Gérer les élèves</p>
    </a>
</div>
@endif
@endsection
