<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'DejaVu Sans', sans-serif; font-size: 9pt; color: #1e293b; background: #fff; }

.header { background: #059669; color: #fff; padding: 14pt 18pt; margin-bottom: 14pt; }
.header-inner { display: flex; justify-content: space-between; align-items: flex-start; }
.org-name { font-size: 14pt; font-weight: 700; margin-bottom: 2pt; }
.doc-title { font-size: 11pt; font-weight: 700; background: rgba(255,255,255,.2); padding: 4pt 10pt; border-radius: 4pt; }
.doc-year  { font-size: 8pt; color: rgba(255,255,255,.85); margin-top: 3pt; text-align: right; }

.student-box { border: 1.5pt solid #10b981; border-radius: 6pt; padding: 10pt 14pt; margin-bottom: 14pt; display: flex; justify-content: space-between; align-items: center; background: #f0fdf4; }
.student-name { font-size: 13pt; font-weight: 700; color: #065f46; }
.student-info  { font-size: 8pt; color: #047857; margin-top: 3pt; }
.badge { display: inline-block; padding: 2pt 8pt; border-radius: 3pt; font-size: 7.5pt; font-weight: 700; }

.section-title { font-size: 9pt; font-weight: 700; color: #fff; background: #0f172a; padding: 5pt 10pt; margin-bottom: 0; }
table { width: 100%; border-collapse: collapse; margin-bottom: 12pt; }
th { background: #f8fafc; font-size: 7.5pt; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: .04em; padding: 5pt 8pt; border: 0.5pt solid #e2e8f0; text-align: left; }
td { padding: 5pt 8pt; border: 0.5pt solid #e2e8f0; font-size: 8.5pt; vertical-align: middle; }
tr.done td { background: #f0fdf4; }
tr.pending td { background: #fff; }
tr.missing td { background: #fef2f2; }
.amount { text-align: right; font-weight: 700; }
.green  { color: #15803d; }
.red    { color: #dc2626; }
.gray   { color: #94a3b8; }
.badge-ok  { background: #dcfce7; color: #15803d; }
.badge-ko  { background: #fee2e2; color: #b91c1c; }
.badge-opt { background: #f1f5f9; color: #64748b; }

.summary-box { border: 1.5pt solid #e2e8f0; border-radius: 6pt; padding: 12pt 14pt; background: #f8fafc; margin-bottom: 14pt; }
.summary-row { display: flex; justify-content: space-between; padding: 3pt 0; border-bottom: 0.5pt solid #e2e8f0; }
.summary-row:last-child { border-bottom: none; padding-top: 6pt; }
.summary-total { font-size: 11pt; font-weight: 700; color: #0f172a; }
.summary-label { font-size: 8.5pt; color: #64748b; }
.pct-bar-bg { height: 7pt; background: #e2e8f0; border-radius: 4pt; overflow: hidden; margin-top: 6pt; }
.pct-bar { height: 100%; border-radius: 4pt; }

.history-title { font-size: 9pt; font-weight: 700; color: #374151; margin-bottom: 5pt; }
.footer { border-top: 0.5pt solid #e2e8f0; padding-top: 8pt; margin-top: 14pt; display: flex; justify-content: space-between; }
.footer-txt { font-size: 7.5pt; color: #94a3b8; font-style: italic; }
</style>
</head>
<body>

{{-- EN-TÊTE --}}
<div class="header">
    <div class="header-inner">
        <div>
            <div class="org-name">{{ $org->name }}</div>
            <div style="font-size:8pt;color:rgba(255,255,255,.8);">Année scolaire {{ $year }}</div>
        </div>
        <div style="text-align:right;">
            <div class="doc-title">FACTURE SCOLAIRE</div>
            <div class="doc-year">Émis le {{ now()->format('d/m/Y') }}</div>
        </div>
    </div>
</div>

{{-- ÉLÈVE --}}
<div class="student-box">
    <div>
        <div class="student-name">{{ strtoupper($student->last_name) }} {{ $student->first_name }}</div>
        <div class="student-info">
            {{ $student->classroom?->name ?? 'Aucune classe' }}
            @if($student->classroom?->educationLevel) · {{ $student->classroom->educationLevel->name }} @endif
            @if($student->student_code) · Code : {{ $student->student_code }} @endif
        </div>
    </div>
    @php
        $totalPct = $totalExpected > 0 ? min(100, round($totalPaid / $totalExpected * 100)) : 0;
        $remaining = max(0, $totalExpected - $totalPaid);
    @endphp
    <div style="text-align:right;">
        <div style="font-size:7pt;color:#047857;margin-bottom:3pt;">Taux de règlement</div>
        <div style="font-size:16pt;font-weight:700;color:#065f46;">{{ $totalPct }}%</div>
        @if($remaining > 0)
            <div style="font-size:7.5pt;color:#dc2626;font-weight:600;">Reste : {{ number_format($remaining, 0, ',', ' ') }} FCFA</div>
        @else
            <div style="font-size:7.5pt;color:#15803d;font-weight:700;">Tout réglé ✓</div>
        @endif
    </div>
</div>

{{-- ======= INSCRIPTION ======= --}}
@if($fee)
<div class="section-title">FRAIS D'INSCRIPTION</div>
<table>
    <thead><tr>
        <th>Désignation</th>
        <th>Statut</th>
        <th class="amount">Montant dû</th>
        <th class="amount">Versé</th>
        <th class="amount">Reste</th>
    </tr></thead>
    <tbody>
    @php
        $inscExpected = (float)$fee->inscription_fee;
        $inscDone = (float)$inscPaid >= $inscExpected && $inscExpected > 0;
        $inscRest = max(0, $inscExpected - (float)$inscPaid);
        $rowClass = $inscDone ? 'done' : ($inscPaid > 0 ? 'pending' : 'missing');
    @endphp
    <tr class="{{ $rowClass }}">
        <td>Frais d'inscription <span class="badge badge-ko">Obligatoire</span></td>
        <td>
            @if($inscDone)
                <span class="badge badge-ok">Payé</span>
            @elseif($inscPaid > 0)
                <span class="badge" style="background:#fffbeb;color:#b45309;">Partiel</span>
            @else
                <span class="badge badge-ko">Non payé</span>
            @endif
        </td>
        <td class="amount">{{ number_format($inscExpected, 0, ',', ' ') }} FCFA</td>
        <td class="amount {{ $inscPaid > 0 ? 'green' : 'gray' }}">{{ number_format($inscPaid, 0, ',', ' ') }} FCFA</td>
        <td class="amount {{ $inscRest > 0 ? 'red' : 'green' }}">{{ number_format($inscRest, 0, ',', ' ') }} FCFA</td>
    </tr>
    </tbody>
</table>

{{-- ======= PENSION ======= --}}
<div class="section-title">PENSION SCOLAIRE</div>
<table>
    <thead><tr>
        <th>Tranche</th>
        <th>Échéance</th>
        <th>Statut</th>
        <th class="amount">Montant dû</th>
        <th class="amount">Versé</th>
        <th class="amount">Reste</th>
    </tr></thead>
    <tbody>
    @foreach($tranchesData as $td)
    @php
        $rowClass = $td['done'] ? 'done' : ($td['amt_paid'] > 0 ? 'pending' : 'missing');
        $late = isset($td['tranche']->due_date) && $td['tranche']->due_date && $td['tranche']->due_date->isPast() && !$td['done'];
    @endphp
    <tr class="{{ $rowClass }}">
        <td>{{ $td['tranche']->label }} <span class="badge badge-ko">Obligatoire</span></td>
        <td>{{ $td['tranche']->due_date ? $td['tranche']->due_date->format('d/m/Y') : '—' }}
            @if($late) <span class="badge badge-ko">En retard</span> @endif
        </td>
        <td>
            @if($td['done'])
                <span class="badge badge-ok">Payé</span>
            @elseif($td['amt_paid'] > 0)
                <span class="badge" style="background:#fffbeb;color:#b45309;">Partiel</span>
            @else
                <span class="badge badge-ko">Non payé</span>
            @endif
        </td>
        <td class="amount">{{ number_format($td['amt_due'], 0, ',', ' ') }} FCFA</td>
        <td class="amount {{ $td['amt_paid'] > 0 ? 'green' : 'gray' }}">{{ number_format($td['amt_paid'], 0, ',', ' ') }} FCFA</td>
        <td class="amount {{ $td['remaining'] > 0 ? 'red' : 'green' }}">{{ number_format($td['remaining'], 0, ',', ' ') }} FCFA</td>
    </tr>
    @endforeach
    </tbody>
</table>
@endif

{{-- ======= AUTRES FRAIS ======= --}}
@if(count($extraFeesData) > 0)
<div class="section-title">AUTRES FRAIS</div>
<table>
    <thead><tr>
        <th>Désignation</th>
        <th>Fréquence</th>
        <th>Type</th>
        <th>Statut</th>
        <th class="amount">Montant dû</th>
        <th class="amount">Versé</th>
        <th class="amount">Reste</th>
    </tr></thead>
    <tbody>
    @foreach($extraFeesData as $ed)
    @php
        $rowClass = $ed['done'] ? 'done' : ($ed['amt_paid'] > 0 ? 'pending' : 'missing');
    @endphp
    <tr class="{{ $rowClass }}">
        <td>{{ $ed['type']->label }}</td>
        <td>
            @if($ed['type']->frequency === 'monthly')
                {{ number_format($ed['type']->amount, 0, ',', ' ') }} × {{ $schoolMonths }} mois
            @else
                Annuel
            @endif
        </td>
        <td>
            @if($ed['type']->is_optional)
                <span class="badge badge-opt">Facultatif</span>
            @else
                <span class="badge badge-ko">Obligatoire</span>
            @endif
        </td>
        <td>
            @if($ed['done'])
                <span class="badge badge-ok">Payé</span>
            @elseif($ed['amt_paid'] > 0)
                <span class="badge" style="background:#fffbeb;color:#b45309;">Partiel</span>
            @else
                <span class="badge badge-ko">Non payé</span>
            @endif
        </td>
        <td class="amount">{{ number_format($ed['amt_due'], 0, ',', ' ') }} FCFA</td>
        <td class="amount {{ $ed['amt_paid'] > 0 ? 'green' : 'gray' }}">{{ number_format($ed['amt_paid'], 0, ',', ' ') }} FCFA</td>
        <td class="amount {{ $ed['remaining'] > 0 ? 'red' : 'green' }}">{{ number_format($ed['remaining'], 0, ',', ' ') }} FCFA</td>
    </tr>
    @endforeach
    </tbody>
</table>
@endif

{{-- ======= RÉCAPITULATIF ======= --}}
<div class="summary-box">
    <div class="summary-row">
        <span class="summary-label">Total attendu</span>
        <span style="font-weight:700;">{{ number_format($totalExpected, 0, ',', ' ') }} FCFA</span>
    </div>
    <div class="summary-row">
        <span class="summary-label">Total versé</span>
        <span class="green" style="font-weight:700;">{{ number_format($totalPaid, 0, ',', ' ') }} FCFA</span>
    </div>
    @php $rem = max(0, $totalExpected - $totalPaid); @endphp
    <div class="summary-row">
        <span class="summary-label">Reste à payer</span>
        <span class="{{ $rem > 0 ? 'red' : 'green' }}" style="font-weight:700;">{{ number_format($rem, 0, ',', ' ') }} FCFA</span>
    </div>
    <div class="summary-row">
        <span class="summary-total">SOLDE</span>
        <span class="summary-total {{ $rem > 0 ? 'red' : 'green' }}">{{ $rem > 0 ? '-' : '' }}{{ number_format(abs($rem), 0, ',', ' ') }} FCFA</span>
    </div>
    @if($totalExpected > 0)
    <div class="pct-bar-bg">
        <div class="pct-bar" style="width:{{ $totalPct }}%;background:{{ $totalPct >= 100 ? '#10b981' : ($totalPct >= 50 ? '#f59e0b' : '#ef4444') }};"></div>
    </div>
    <div style="text-align:right;font-size:7.5pt;color:#64748b;margin-top:3pt;">{{ $totalPct }}% réglé</div>
    @endif
</div>

{{-- ======= HISTORIQUE DES PAIEMENTS ======= --}}
@if($payments->isNotEmpty())
<div class="history-title">HISTORIQUE DES PAIEMENTS ({{ $payments->count() }})</div>
<table>
    <thead><tr>
        <th>Date</th>
        <th>Type</th>
        <th>Désignation</th>
        <th>Référence</th>
        <th class="amount">Montant</th>
    </tr></thead>
    <tbody>
    @foreach($payments as $pay)
    <tr>
        <td>{{ $pay->payment_date->format('d/m/Y') }}</td>
        <td>
            @if($pay->payment_type === 'inscription') <span class="badge" style="background:#dbeafe;color:#1d4ed8;">INSCR.</span>
            @elseif($pay->payment_type === 'pension')  <span class="badge" style="background:#dcfce7;color:#15803d;">PENS.</span>
            @else <span class="badge" style="background:#fef3c7;color:#b45309;">AUTRE</span>
            @endif
        </td>
        <td>
            @if($pay->payment_type === 'inscription') Inscription
            @elseif($pay->payment_type === 'pension' && $pay->pensionTranche) {{ $pay->pensionTranche->label }}
            @elseif($pay->payment_type === 'extra' && $pay->extraFeeType) {{ $pay->extraFeeType->label }}
            @else Paiement
            @endif
            @if($pay->note) — <span style="color:#94a3b8;font-style:italic;">{{ $pay->note }}</span> @endif
        </td>
        <td style="color:#64748b;">{{ $pay->reference ?? '—' }}</td>
        <td class="amount green">{{ number_format($pay->amount_paid, 0, ',', ' ') }} FCFA</td>
    </tr>
    @endforeach
    </tbody>
</table>
@endif

{{-- PIED --}}
<div class="footer">
    <div class="footer-txt">{{ $org->name }} · Année {{ $year }}</div>
    <div class="footer-txt">Document généré le {{ now()->format('d/m/Y à H:i') }}</div>
</div>

</body>
</html>
