@extends('layouts.app')
@section('title', 'Choisir un plan')

@section('content')

{{-- Header --}}
<div style="text-align:center;margin-bottom:2.5rem;">
    <div style="width:3.5rem;height:3.5rem;border-radius:1rem;background:linear-gradient(135deg,#6366f1,#a78bfa);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;box-shadow:0 4px 14px rgba(99,102,241,.35);">
        <svg style="width:1.6rem;height:1.6rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
        </svg>
    </div>
    <h1 style="font-size:1.875rem;font-weight:800;color:#0f172a;margin:0 0 .5rem;">Plans d'abonnement</h1>
    <p style="font-size:.9375rem;color:#64748b;margin:0;max-width:32rem;margin-left:auto;margin-right:auto;">Choisissez le plan adapté à votre établissement et la période de facturation.</p>
</div>

{{-- Period tabs --}}
<div style="display:flex;justify-content:center;margin-bottom:2.5rem;">
    <div style="display:inline-flex;background:#f1f5f9;border-radius:.875rem;padding:.25rem;gap:.25rem;">
        @foreach($billingPeriods as $key => $label)
            <a href="{{ route('plans.index', ['period' => $key]) }}"
               style="position:relative;padding:.5rem 1.25rem;border-radius:.625rem;font-size:.8125rem;font-weight:600;text-decoration:none;transition:all .15s;
                      {{ $selectedPeriod === $key
                          ? 'background:#fff;color:#4f46e5;box-shadow:0 1px 3px rgba(0,0,0,.08);'
                          : 'color:#64748b;' }}"
               @if($selectedPeriod !== $key)
               onmouseover="this.style.color='#1e293b'" onmouseout="this.style.color='#64748b'"
               @endif>
                {{ $label }}
                @if($key !== 'monthly')
                    @php $samplePlan = $plans->first(); @endphp
                    @if($samplePlan && $samplePlan->discountFor($key))
                        <span style="margin-left:.375rem;display:inline-flex;align-items:center;padding:.1rem .4rem;background:#dcfce7;border-radius:999px;font-size:.65rem;font-weight:700;color:#16a34a;">
                            -{{ $samplePlan->discountFor($key) }}
                        </span>
                    @endif
                @endif
            </a>
        @endforeach
    </div>
</div>

{{-- Plans grid --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem;max-width:1000px;margin:0 auto;">
    @foreach($plans as $plan)
        @php
            $price   = $plan->priceFor($selectedPeriod);
            $months  = \App\Models\Plan::monthsFor($selectedPeriod);
            $discount = $plan->discountFor($selectedPeriod);
            $periodLabel = $billingPeriods[$selectedPeriod];
        @endphp

        <div style="position:relative;display:flex;flex-direction:column;border-radius:1.5rem;
                    {{ $plan->is_featured
                        ? 'border:2px solid #6366f1;box-shadow:0 8px 30px rgba(99,102,241,.2);background:#fff;'
                        : 'border:1.5px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);background:#fff;' }}
                    transition:box-shadow .15s,transform .15s;"
             onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='{{ $plan->is_featured ? '0 12px 40px rgba(99,102,241,.25)' : '0 4px 16px rgba(0,0,0,.1)' }}'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='{{ $plan->is_featured ? '0 8px 30px rgba(99,102,241,.2)' : '0 1px 3px rgba(0,0,0,.06)' }}'">

            {{-- Badge --}}
            @if($plan->badge_label)
                <div style="position:absolute;top:-14px;left:50%;transform:translateX(-50%);">
                    <span style="display:inline-flex;align-items:center;padding:.3rem 1rem;border-radius:999px;font-size:.75rem;font-weight:700;letter-spacing:.03em;box-shadow:0 2px 8px rgba(0,0,0,.12);
                                {{ $plan->is_featured ? 'background:linear-gradient(135deg,#6366f1,#818cf8);color:#fff;' : 'background:#1e293b;color:#fff;' }}">
                        {{ $plan->badge_label }}
                    </span>
                </div>
            @endif

            <div style="padding:1.75rem;display:flex;flex-direction:column;flex:1;">

                {{-- Plan icon + name --}}
                <div style="display:flex;align-items:center;gap:.875rem;margin-bottom:1.25rem;">
                    <div style="width:2.75rem;height:2.75rem;border-radius:.875rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;
                                {{ $plan->is_featured ? 'background:linear-gradient(135deg,#6366f1,#818cf8);box-shadow:0 4px 12px rgba(99,102,241,.3);' : 'background:linear-gradient(135deg,#f1f5f9,#e2e8f0);' }}">
                        <svg style="width:1.25rem;height:1.25rem;color:{{ $plan->is_featured ? '#fff' : '#64748b' }};" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 style="font-size:1.125rem;font-weight:800;color:#0f172a;margin:0 0 .15rem;">{{ $plan->name }}</h2>
                        <p style="font-size:.8rem;color:#94a3b8;margin:0;line-height:1.4;">{{ $plan->description }}</p>
                    </div>
                </div>

                {{-- Prix --}}
                <div style="margin-bottom:1rem;">
                    <div style="display:flex;align-items:baseline;gap:.25rem;">
                        <span style="font-size:2.5rem;font-weight:800;line-height:1;color:{{ $plan->is_featured ? '#4f46e5' : '#0f172a' }};">
                            {{ number_format($price, 0, ',', ' ') }}
                        </span>
                        <span style="font-size:.875rem;color:#94a3b8;font-weight:600;">FCFA</span>
                    </div>
                    <p style="font-size:.75rem;color:#94a3b8;margin:.25rem 0 0;">
                        / {{ $periodLabel }}
                        @if($months > 1)
                            · ~{{ number_format(intval($price / $months), 0, ',', ' ') }} FCFA / mois
                        @endif
                    </p>
                </div>

                {{-- Remise --}}
                @if($discount)
                    <div style="margin-bottom:1.25rem;">
                        <span style="display:inline-flex;align-items:center;gap:.375rem;padding:.3rem .75rem;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:999px;font-size:.75rem;font-weight:600;color:#15803d;">
                            <svg style="width:.8rem;height:.8rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg>
                            Économisez {{ $discount }}
                        </span>
                    </div>
                @else
                    <div style="margin-bottom:1.25rem;height:1.75rem;"></div>
                @endif

                {{-- Limites --}}
                <div style="border-radius:.875rem;background:#f8fafc;border:1.5px solid #f1f5f9;padding:.875rem 1rem;margin-bottom:1.25rem;">
                    <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin:0 0 .625rem;">Limites incluses</p>
                    <div style="display:flex;flex-direction:column;gap:.4rem;">
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:.8125rem;">
                            <span style="color:#64748b;display:flex;align-items:center;gap:.4rem;">
                                <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/></svg>
                                Élèves
                            </span>
                            <span style="font-weight:700;color:#1e293b;">{{ $plan->max_students ? number_format($plan->max_students) : '∞ illimités' }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:.8125rem;">
                            <span style="color:#64748b;display:flex;align-items:center;gap:.4rem;">
                                <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                                Salles de classe
                            </span>
                            <span style="font-weight:700;color:#1e293b;">{{ $plan->max_classrooms ?? '∞ illimitées' }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:.8125rem;">
                            <span style="color:#64748b;display:flex;align-items:center;gap:.4rem;">
                                <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Utilisateurs
                            </span>
                            <span style="font-weight:700;color:#1e293b;">{{ $plan->max_users ?? '∞ illimités' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Fonctionnalités --}}
                @if($plan->features)
                    <ul style="list-style:none;padding:0;margin:0 0 1.5rem;display:flex;flex-direction:column;gap:.5rem;flex:1;">
                        @foreach($plan->features as $feature)
                            <li style="display:flex;align-items:flex-start;gap:.5rem;font-size:.8125rem;color:#374151;">
                                <svg style="width:.875rem;height:.875rem;color:#22c55e;flex-shrink:0;margin-top:.125rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div style="flex:1;"></div>
                @endif

                {{-- CTA --}}
                <form method="POST" action="{{ route('subscriptions.store') }}" style="margin-top:auto;">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                    <input type="hidden" name="billing_period" value="{{ $selectedPeriod }}">
                    <button type="submit"
                        style="width:100%;padding:.75rem 1.25rem;border-radius:.875rem;font-size:.875rem;font-weight:700;border:none;cursor:pointer;transition:all .15s;
                               {{ $plan->is_featured
                                   ? 'background:linear-gradient(135deg,#6366f1,#818cf8);color:#fff;box-shadow:0 4px 12px rgba(99,102,241,.35);'
                                   : 'background:#0f172a;color:#fff;box-shadow:0 2px 8px rgba(0,0,0,.15);' }}"
                        onmouseover="this.style.transform='translateY(-1px)';this.style.opacity='.9'"
                        onmouseout="this.style.transform='translateY(0)';this.style.opacity='1'">
                        Choisir ce plan
                    </button>
                </form>

            </div>
        </div>
    @endforeach
</div>

{{-- Footer note --}}
<p style="text-align:center;font-size:.75rem;color:#94a3b8;margin-top:2.5rem;padding-bottom:.5rem;">
    Tous les prix sont en Francs CFA (FCFA). Vous pouvez changer de plan à tout moment.
</p>

@endsection
