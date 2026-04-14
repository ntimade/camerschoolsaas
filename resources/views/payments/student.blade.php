@extends('layouts.app')
@section('title', 'Paiements — ' . $student->full_name)
@section('page-title', 'Suivi financier élève')

@section('content')
<div style="max-width:860px;">

    {{-- Breadcrumb + boutons --}}
    <div style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:1.25rem;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:.5rem;font-size:.8rem;">
            <a href="{{ route('payments.dashboard') }}" style="color:#10b981;text-decoration:none;font-weight:600;">← Tableau de bord</a>
            <span style="color:#cbd5e1;">›</span>
            <span style="color:#64748b;">{{ $student->full_name }}</span>
        </div>
        <div style="display:flex;gap:.5rem;">
            <a href="{{ route('students.show', $student) }}"
               style="display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.775rem;font-weight:600;color:#64748b;text-decoration:none;">
                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Dossier élève
            </a>
            <a href="{{ route('payments.invoice.pdf', $student) }}" target="_blank"
               style="display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;background:linear-gradient(135deg,#10b981,#059669);border:none;border-radius:.75rem;font-size:.775rem;font-weight:700;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(16,185,129,.3);">
                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Télécharger Facture PDF
            </a>
        </div>
    </div>

    {{-- Flash success --}}
    @if(session('status'))
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.75rem;padding:.875rem 1rem;margin-bottom:1.25rem;font-size:.875rem;color:#15803d;font-weight:500;">
            {{ session('status') }}
        </div>
    @endif

    {{-- Erreurs --}}
    @if($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:.75rem;padding:.875rem 1rem;margin-bottom:1.25rem;font-size:.875rem;color:#dc2626;">
            @foreach($errors->all() as $err)
                <p style="margin:0 0 .25rem;">{{ $err }}</p>
            @endforeach
        </div>
    @endif

    {{-- Header élève --}}
    @php
        $pensionPaid    = $payments->where('payment_type', 'pension')->sum('amount_paid');
        $extraTotalDue  = collect($extraFeesData)->sum('amt_due');
        $extraTotalPaid = collect($extraFeesData)->sum('amt_paid');
        $totalExpected  = ($fee ? (float)$fee->inscription_fee + (float)$fee->pension_total : 0) + $extraTotalDue;
        $totalPaid      = (float)$inscPaid + (float)$pensionPaid + (float)$extraTotalPaid;
        $totalPct       = $totalExpected > 0 ? min(100, round($totalPaid / $totalExpected * 100)) : 0;
        $avatarColors   = ['#6366f1', '#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6'];
        $avatarColor    = $avatarColors[crc32($student->last_name) % 5];
    @endphp

    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;padding:1.25rem 1.5rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:1.25rem;box-shadow:0 1px 6px rgba(0,0,0,.04);">
        @if($student->photo_url)
            <img src="{{ $student->photo_url }}" style="width:3.5rem;height:3.5rem;border-radius:.875rem;object-fit:cover;flex-shrink:0;">
        @else
            <div style="width:3.5rem;height:3.5rem;border-radius:.875rem;background:{{ $avatarColor }};display:flex;align-items:center;justify-content:center;font-size:1.25rem;font-weight:800;color:#fff;flex-shrink:0;">
                {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
            </div>
        @endif
        <div style="flex:1;">
            <h2 style="font-size:1.125rem;font-weight:800;color:#0f172a;margin:0 0 .25rem;">{{ $student->full_name }}</h2>
            <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                @if($student->classroom)
                    <span style="font-size:.775rem;font-weight:600;background:#f0fdf4;color:#15803d;padding:.2rem .625rem;border-radius:999px;border:1px solid #bbf7d0;">{{ $student->classroom->name }}</span>
                @endif
                <span style="font-size:.775rem;color:#94a3b8;">{{ $year }}</span>
            </div>
        </div>
        @if($totalExpected > 0)
            <div style="text-align:right;">
                <p style="font-size:.75rem;color:#94a3b8;margin:0 0 .25rem;">Total réglé</p>
                <p style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0;">{{ $totalPct }}%</p>
                <p style="font-size:.75rem;color:#64748b;margin:0;">{{ number_format($totalPaid, 0, ',', ' ') }} / {{ number_format($totalExpected, 0, ',', ' ') }} FCFA</p>
            </div>
        @endif
    </div>

    {{-- ======================== SECTION INSCRIPTION + PENSION ======================== --}}
    @if($fee)

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem;">

        {{-- Inscription --}}
        <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);">
            <div style="padding:.875rem 1.125rem;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-bottom:1px solid #bfdbfe;">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.2rem;">
                    <p style="font-size:.75rem;font-weight:700;color:#1e40af;text-transform:uppercase;letter-spacing:.06em;margin:0;">Inscription</p>
                    <span style="font-size:.65rem;font-weight:700;background:#fef2f2;color:#b91c1c;padding:.1rem .4rem;border-radius:.35rem;">Obligatoire</span>
                </div>
                <p style="font-size:1.25rem;font-weight:800;color:#1e293b;margin:0;">
                    {{ number_format($fee->inscription_fee, 0, ',', ' ') }}
                    <span style="font-size:.7rem;font-weight:500;color:#64748b;">FCFA</span>
                </p>
            </div>
            <div style="padding:1rem 1.125rem;">
                @php $inscPct = $fee->inscription_fee > 0 ? min(100, round($inscPaid / $fee->inscription_fee * 100)) : 0; @endphp
                @if($inscPaid >= $fee->inscription_fee && $fee->inscription_fee > 0)
                    <div style="display:flex;align-items:center;gap:.5rem;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.75rem;padding:.625rem .875rem;margin-bottom:.875rem;">
                        <svg style="width:1rem;height:1rem;color:#10b981;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span style="font-size:.8125rem;font-weight:700;color:#15803d;">Payé intégralement</span>
                    </div>
                @else
                    <div style="margin-bottom:.875rem;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:.35rem;">
                            <span style="font-size:.75rem;color:#64748b;">Versé : {{ number_format($inscPaid, 0, ',', ' ') }}</span>
                            <span style="font-size:.75rem;font-weight:700;color:#ef4444;">Reste : {{ number_format(max(0, $fee->inscription_fee - $inscPaid), 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div style="height:.5rem;background:#f1f5f9;border-radius:999px;overflow:hidden;">
                            <div style="height:100%;width:{{ $inscPct }}%;background:#3b82f6;border-radius:999px;"></div>
                        </div>
                    </div>
                @endif
                <button onclick="openModal('inscription', null)" style="width:100%;padding:.5rem;background:linear-gradient(135deg,#3b82f6,#1d4ed8);border:none;border-radius:.75rem;color:#fff;font-size:.8125rem;font-weight:700;cursor:pointer;">+ Verser</button>
            </div>
        </div>

        {{-- Pension résumé --}}
        <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);">
            <div style="padding:.875rem 1.125rem;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-bottom:1px solid #bbf7d0;">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.2rem;">
                    <p style="font-size:.75rem;font-weight:700;color:#166534;text-transform:uppercase;letter-spacing:.06em;margin:0;">Pension</p>
                    <span style="font-size:.65rem;font-weight:700;background:#fef2f2;color:#b91c1c;padding:.1rem .4rem;border-radius:.35rem;">Obligatoire</span>
                </div>
                <p style="font-size:1.25rem;font-weight:800;color:#1e293b;margin:0;">
                    {{ number_format($fee->pension_total, 0, ',', ' ') }}
                    <span style="font-size:.7rem;font-weight:500;color:#64748b;">FCFA</span>
                </p>
            </div>
            <div style="padding:1rem 1.125rem;">
                @php $pensionPct = $fee->pension_total > 0 ? min(100, round($pensionPaid / $fee->pension_total * 100)) : 0; @endphp
                <div style="display:flex;justify-content:space-between;margin-bottom:.35rem;">
                    <span style="font-size:.75rem;color:#64748b;">{{ number_format($pensionPaid, 0, ',', ' ') }} FCFA</span>
                    <span style="font-size:.75rem;font-weight:700;color:#10b981;">{{ $pensionPct }}%</span>
                </div>
                <div style="height:.5rem;background:#f1f5f9;border-radius:999px;overflow:hidden;margin-bottom:.875rem;">
                    <div style="height:100%;width:{{ $pensionPct }}%;background:#10b981;border-radius:999px;"></div>
                </div>
                <p style="font-size:.75rem;color:#64748b;margin:0;">{{ count($tranchesData) }} tranche(s) — voir détail ci-dessous</p>
            </div>
        </div>

    </div>

    {{-- Tranches pension --}}
    @if(count($tranchesData) > 0)
        <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;margin-bottom:1.25rem;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);">
            <div style="padding:.875rem 1.25rem;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-bottom:1px solid #bbf7d0;">
                <p style="font-size:.875rem;font-weight:700;color:#166534;margin:0;">Tranches de pension</p>
            </div>
            @foreach($tranchesData as $td)
                @php
                    $tdBg        = $td['done'] ? '#f0fdf4' : ($td['late'] ? '#fef2f2' : '#f8fafc');
                    $tdBorder    = $td['done'] ? '#bbf7d0' : ($td['late'] ? '#fecaca' : '#e2e8f0');
                    $tdBar       = $td['done'] ? '#10b981' : ($td['late'] ? '#ef4444' : '#6366f1');
                    $tdDateColor = $td['late'] ? '#ef4444' : '#94a3b8';
                @endphp
                <div style="padding:1rem 1.25rem;border-bottom:1px solid #f8fafc;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:.5rem;">
                        <div style="display:flex;align-items:center;gap:.625rem;">
                            <div style="width:1.75rem;height:1.75rem;border-radius:.4rem;background:{{ $tdBg }};border:1.5px solid {{ $tdBorder }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                @if($td['done'])
                                    <svg style="width:.7rem;height:.7rem;color:#10b981;" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @elseif($td['late'])
                                    <svg style="width:.7rem;height:.7rem;color:#ef4444;" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/>
                                    </svg>
                                @else
                                    <span style="width:.5rem;height:.5rem;border-radius:50%;background:#94a3b8;display:block;"></span>
                                @endif
                            </div>
                            <div>
                                <p style="font-size:.875rem;font-weight:700;color:#0f172a;margin:0;">{{ $td['tranche']->label }}</p>
                                @if($td['tranche']->due_date)
                                    <p style="font-size:.725rem;color:{{ $tdDateColor }};margin:0;">
                                        Échéance : {{ $td['tranche']->due_date->format('d/m/Y') }}
                                        @if($td['late'])
                                            &nbsp;— EN RETARD
                                        @endif
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <div style="text-align:right;">
                                <p style="font-size:.875rem;font-weight:700;color:#0f172a;margin:0;">{{ number_format($td['amt_paid'], 0, ',', ' ') }} / {{ number_format($td['amt_due'], 0, ',', ' ') }}</p>
                                <p style="font-size:.7rem;color:#94a3b8;margin:0;">FCFA · {{ $td['pct'] }}%</p>
                            </div>
                            @if(!$td['done'])
                                <button onclick="openModal('pension', {{ $td['tranche']->id }})" style="padding:.375rem .875rem;background:linear-gradient(135deg,#10b981,#059669);border:none;border-radius:.625rem;color:#fff;font-size:.775rem;font-weight:700;cursor:pointer;white-space:nowrap;">Verser</button>
                            @endif
                        </div>
                    </div>
                    <div style="height:.4rem;background:#f1f5f9;border-radius:999px;overflow:hidden;">
                        <div style="height:100%;width:{{ $td['pct'] }}%;background:{{ $tdBar }};border-radius:999px;"></div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @endif
    {{-- fin @if($fee) --}}

    {{-- ======================== AUTRES FRAIS ======================== --}}
    @if(count($extraFeesData) > 0)
        <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;margin-bottom:1.25rem;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);">
            <div style="padding:.875rem 1.25rem;background:linear-gradient(135deg,#fffbeb,#fef3c7);border-bottom:1px solid #fde68a;display:flex;align-items:center;justify-content:space-between;">
                <p style="font-size:.875rem;font-weight:700;color:#92400e;margin:0;">Autres frais</p>
                <span style="font-size:.75rem;color:#b45309;">{{ count($extraFeesData) }} type(s)</span>
            </div>
            @foreach($extraFeesData as $ed)
                @php
                    $edInitial  = mb_strtoupper(mb_substr($ed['type']->label, 0, 1));
                    $edBarColor = $ed['done'] ? '#f59e0b' : '#fb923c';
                    $isOptional = $ed['type']->is_optional;
                @endphp
                <div style="padding:1rem 1.25rem;border-bottom:1px solid #f8fafc;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:.5rem;">
                        <div style="display:flex;align-items:center;gap:.625rem;">
                            <div style="width:1.75rem;height:1.75rem;border-radius:.4rem;background:#fffbeb;border:1.5px solid {{ $isOptional ? '#e2e8f0' : '#fecaca' }};display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:800;color:#f59e0b;">
                                @if($ed['done'])
                                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @else
                                    {{ $edInitial }}
                                @endif
                            </div>
                            <div>
                                <div style="display:flex;align-items:center;gap:.375rem;flex-wrap:wrap;">
                                    <p style="font-size:.875rem;font-weight:700;color:#0f172a;margin:0;">{{ $ed['type']->label }}</p>
                                    @if($isOptional)
                                        <span style="font-size:.65rem;font-weight:700;background:#f1f5f9;color:#64748b;padding:.1rem .4rem;border-radius:.35rem;">Facultatif</span>
                                    @else
                                        <span style="font-size:.65rem;font-weight:700;background:#fef2f2;color:#b91c1c;padding:.1rem .4rem;border-radius:.35rem;">Obligatoire</span>
                                    @endif
                                </div>
                                @if($ed['done'])
                                    <p style="font-size:.725rem;color:#10b981;font-weight:600;margin:.1rem 0 0;">Payé intégralement</p>
                                @elseif($ed['type']->frequency === 'monthly')
                                    <p style="font-size:.7rem;color:#64748b;margin:.1rem 0 0;">{{ number_format($ed['type']->amount, 0, ',', ' ') }} FCFA × {{ $schoolMonths }} mois</p>
                                @endif
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <div style="text-align:right;">
                                <p style="font-size:.875rem;font-weight:700;color:#0f172a;margin:0;">{{ number_format($ed['amt_paid'], 0, ',', ' ') }} / {{ number_format($ed['amt_due'], 0, ',', ' ') }}</p>
                                <p style="font-size:.7rem;color:#94a3b8;margin:0;">FCFA · {{ $ed['pct'] }}%</p>
                            </div>
                            @if(!$ed['done'] || $ed['type']->is_payable_in_parts)
                                <button onclick="openModal('extra', {{ $ed['type']->id }})" style="padding:.375rem .875rem;background:linear-gradient(135deg,#f59e0b,#d97706);border:none;border-radius:.625rem;color:#fff;font-size:.775rem;font-weight:700;cursor:pointer;white-space:nowrap;">Verser</button>
                            @endif
                        </div>
                    </div>
                    <div style="height:.4rem;background:#f1f5f9;border-radius:999px;overflow:hidden;">
                        <div style="height:100%;width:{{ $ed['pct'] }}%;background:{{ $edBarColor }};border-radius:999px;"></div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ======================== HISTORIQUE ======================== --}}
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);">
        <div style="padding:.875rem 1.25rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
            <p style="font-size:.875rem;font-weight:700;color:#374151;margin:0;">Historique des paiements</p>
            <span style="font-size:.775rem;color:#94a3b8;">{{ $payments->count() }} paiement(s)</span>
        </div>
        @if($payments->isEmpty())
            <div style="padding:2rem;text-align:center;color:#94a3b8;font-size:.875rem;">Aucun paiement enregistré.</div>
        @else
            @foreach($payments as $pay)
                @php
                    $payBg    = $pay->payment_type === 'inscription' ? '#eff6ff' : ($pay->payment_type === 'pension' ? '#f0fdf4' : '#fffbeb');
                    $payColor = $pay->payment_type === 'inscription' ? '#1d4ed8' : ($pay->payment_type === 'pension' ? '#15803d' : '#b45309');
                    $payTag   = $pay->payment_type === 'inscription' ? 'INS' : ($pay->payment_type === 'pension' ? 'PEN' : 'EXT');
                @endphp
                <div style="display:grid;grid-template-columns:auto 1fr auto auto;gap:1rem;align-items:center;padding:.75rem 1.25rem;border-bottom:1px solid #f8fafc;">
                    <div style="width:2rem;height:2rem;border-radius:.5rem;display:flex;align-items:center;justify-content:center;background:{{ $payBg }};">
                        <span style="font-size:.6rem;font-weight:800;color:{{ $payColor }};">{{ $payTag }}</span>
                    </div>
                    <div>
                        <p style="font-size:.8125rem;font-weight:600;color:#0f172a;margin:0;">
                            @if($pay->payment_type === 'inscription')
                                Inscription
                            @elseif($pay->payment_type === 'pension' && $pay->pensionTranche)
                                {{ $pay->pensionTranche->label }}
                            @elseif($pay->payment_type === 'extra' && $pay->extraFeeType)
                                {{ $pay->extraFeeType->label }}
                            @else
                                Paiement
                            @endif
                        </p>
                        <p style="font-size:.725rem;color:#94a3b8;margin:0;">
                            {{ $pay->payment_date->format('d/m/Y') }}
                            @if($pay->reference)
                                &nbsp;· Réf : {{ $pay->reference }}
                            @endif
                            @if($pay->note)
                                &nbsp;· {{ $pay->note }}
                            @endif
                        </p>
                    </div>
                    <span style="font-size:.9rem;font-weight:700;color:#0f172a;white-space:nowrap;">{{ number_format($pay->amount_paid, 0, ',', ' ') }} FCFA</span>
                    <form method="POST" action="{{ route('payments.destroy', $pay) }}" onsubmit="return confirm('Annuler ce paiement ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="padding:.3rem .625rem;background:#fff;border:1.5px solid #fca5a5;border-radius:.5rem;font-size:.7rem;font-weight:600;color:#ef4444;cursor:pointer;">Annuler</button>
                    </form>
                </div>
            @endforeach
        @endif
    </div>

</div>

{{-- ======================== MODAL PAIEMENT ======================== --}}
<div id="pay-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;align-items:center;justify-content:center;backdrop-filter:blur(4px);">
    <div style="background:#fff;border-radius:1.25rem;padding:1.75rem;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,.2);margin:1rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
            <h3 id="modal-title" style="font-size:1rem;font-weight:800;color:#0f172a;margin:0;">Enregistrer un paiement</h3>
            <button onclick="closeModal()" style="background:none;border:none;font-size:1.25rem;color:#94a3b8;cursor:pointer;">✕</button>
        </div>
        <form method="POST" action="{{ route('payments.store', $student) }}">
            @csrf
            <input type="hidden" name="payment_type" id="modal-type">
            <input type="hidden" name="pension_tranche_id" id="modal-tranche">
            <input type="hidden" name="extra_fee_type_id" id="modal-extra">
            <div style="margin-bottom:1rem;">
                <label style="display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Montant (FCFA) *</label>
                <input type="number" name="amount_paid" min="1" step="0.01" required
                    style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;box-sizing:border-box;" placeholder="0">
            </div>
            <div style="margin-bottom:1rem;">
                <label style="display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Date du paiement *</label>
                <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required
                    style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;box-sizing:border-box;">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.875rem;margin-bottom:1.25rem;">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Référence</label>
                    <input type="text" name="reference" style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;box-sizing:border-box;" placeholder="N° reçu…">
                </div>
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Note</label>
                    <input type="text" name="note" style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;box-sizing:border-box;" placeholder="Optionnel…">
                </div>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end;">
                <button type="button" onclick="closeModal()" style="padding:.625rem 1.25rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.875rem;font-size:.875rem;font-weight:600;color:#64748b;cursor:pointer;">Annuler</button>
                <button type="submit" style="padding:.625rem 1.5rem;background:linear-gradient(135deg,#10b981,#059669);border:none;border-radius:.875rem;color:#fff;font-size:.875rem;font-weight:700;cursor:pointer;">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(type, id) {
    document.getElementById('modal-type').value = type;
    document.getElementById('modal-tranche').value = (type === 'pension') ? id : '';
    document.getElementById('modal-extra').value = (type === 'extra') ? id : '';
    var titles = {
        inscription: 'Paiement — Inscription',
        pension: 'Paiement — Pension',
        extra: 'Paiement — Autres frais'
    };
    document.getElementById('modal-title').textContent = titles[type] || 'Enregistrer un paiement';
    document.getElementById('pay-modal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('pay-modal').style.display = 'none';
}
document.getElementById('pay-modal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function() {
    openModal('{{ old('payment_type', 'inscription') }}', '{{ old('pension_tranche_id', '') }}');
});
</script>
@endif

@endsection
