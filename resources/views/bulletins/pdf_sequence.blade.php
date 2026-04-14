<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<style>
/* ── Reset ── */
* { margin:0; padding:0; box-sizing:border-box; }

/* ── Page A4 : DomPDF utilise @page pour les marges ── */
@page {
    margin: 18mm 20mm 16mm 20mm;
    size: A4 portrait;
}

html, body {
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 8.5pt;
    color: #1a202c;
    background: #fff;
    width: 100%;
}

/* ── Séparateur de page (multi-page non utilisé ici, préventif) ── */
.page-break { page-break-after: always; }

/* ── En-tête établissement ── */
.header-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 6pt;
    padding-bottom: 6pt;
    border-bottom: 2.5pt solid #6366f1;
}
.header-table td { vertical-align: middle; }

/* ── Titre bulletin ── */
.bulletin-title {
    text-align: center;
    padding: 5pt 10pt;
    margin-bottom: 7pt;
    background: #6366f1;
    color: #fff;
    font-size: 10.5pt;
    font-weight: bold;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    border-radius: 4pt;
}

/* ── Tableau infos élève ── */
.info-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 7pt;
    font-size: 8pt;
}
.info-table td {
    padding: 4pt 7pt;
    border: 0.8pt solid #d1d5db;
    vertical-align: middle;
}
.info-table .lbl {
    font-weight: bold;
    color: #4b5563;
    background: #f9fafb;
    width: 18%;
    white-space: nowrap;
}
.info-table .val {
    font-weight: 600;
    color: #111827;
    width: 32%;
}

/* ── Tableau des notes ── */
.notes-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 7pt;
    font-size: 8pt;
}
.notes-table th {
    padding: 4.5pt 3pt;
    font-size: 7pt;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #fff;
    background: #4f46e5;
    border: 0.8pt solid #3730a3;
    text-align: center;
}
.notes-table th.left { text-align: left; padding-left: 6pt; }
.notes-table td {
    padding: 3.5pt 3pt;
    font-size: 8pt;
    border: 0.8pt solid #e5e7eb;
    text-align: center;
    vertical-align: middle;
}
.notes-table td.subj {
    text-align: left;
    padding-left: 6pt;
    font-weight: 600;
    color: #1f2937;
}
.notes-table tfoot td {
    background: #eef2ff;
    border: 0.8pt solid #c7d2fe;
    font-weight: bold;
    color: #4338ca;
    font-size: 8pt;
    padding: 4pt 3pt;
}
.notes-table tfoot td.left { text-align: left; padding-left: 6pt; }

/* ── Badges absence ── */
.aj  { font-size: 6.5pt; color: #1d4ed8; font-weight: bold; background: #dbeafe; padding: 1pt 3pt; border-radius: 2pt; }
.anj { font-size: 6.5pt; color: #dc2626; font-weight: bold; background: #fee2e2; padding: 1pt 3pt; border-radius: 2pt; }

/* ── Résumé (3 boîtes) ── */
.resume-table { width: 100%; border-collapse: collapse; margin-bottom: 8pt; }
.resume-table td { vertical-align: top; padding: 0; }
.box {
    padding: 6pt 8pt;
    border-radius: 5pt;
    text-align: center;
    margin: 0 2pt;
}
.box .val { font-size: 15pt; font-weight: bold; line-height: 1.1; }
.box .sub { font-size: 6.5pt; text-transform: uppercase; letter-spacing: 0.04em; margin-top: 2pt; }
.box .inf { font-size: 6pt; color: #9ca3af; margin-top: 1pt; }

.box-avg  { background: #eef2ff; border: 1pt solid #c7d2fe; }
.box-avg .val { color: #4338ca; }
.box-avg .sub { color: #6366f1; }

.box-rank { background: #fffbeb; border: 1pt solid #fde68a; }
.box-rank .val { color: #92400e; }
.box-rank .sub { color: #d97706; }

.box-men  { background: #f0fdf4; border: 1pt solid #bbf7d0; }
.box-men .sub { color: #16a34a; }

/* ── Zone pied de page ── */
.footer-table { width: 100%; border-collapse: collapse; }
.footer-table td {
    border: 0.8pt solid #e5e7eb;
    padding: 5pt 7pt;
    vertical-align: top;
    font-size: 7.5pt;
}
.footer-lbl {
    font-weight: bold;
    color: #6b7280;
    font-size: 7pt;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 4pt;
    display: block;
}
.footer-line {
    border-bottom: 0.5pt solid #e5e7eb;
    height: 13pt;
    margin-bottom: 3pt;
}
</style>
</head>
<body>

{{-- ══════════════════ EN-TÊTE ÉTABLISSEMENT ══════════════════ --}}
<table class="header-table">
    <tr>
        {{-- Logo / initiale --}}
        <td style="width:52pt;">
            @if($org->logo ?? null)
                <img src="{{ public_path('storage/' . $org->logo) }}" style="width:46pt;height:46pt;object-fit:contain;" />
            @else
                <div style="width:46pt;height:46pt;background:#6366f1;border-radius:6pt;text-align:center;line-height:46pt;color:#fff;font-size:19pt;font-weight:bold;">
                    {{ strtoupper(substr($org->name, 0, 1)) }}
                </div>
            @endif
        </td>

        {{-- Nom + infos --}}
        <td style="text-align:center;">
            <div style="font-size:12pt;font-weight:bold;color:#111827;text-transform:uppercase;letter-spacing:0.05em;">{{ $org->name }}</div>
            <div style="font-size:7.5pt;color:#6b7280;margin-top:2pt;">
                {{ ucfirst($org->sector ?? '') }}
                @if($org->subsystem) &mdash; Sous-système {{ ucfirst($org->subsystem) }} @endif
            </div>
            <div style="font-size:7pt;color:#9ca3af;margin-top:1pt;">République du Cameroun</div>
        </td>

        {{-- Année scolaire --}}
        <td style="width:80pt;text-align:right;">
            <div style="display:inline-block;font-size:7.5pt;font-weight:bold;color:#4338ca;border:1pt solid #c7d2fe;border-radius:4pt;padding:3pt 6pt;background:#eef2ff;">
                {{ $sequence->sequenceSetting->academic_year ?? date('Y').'/'.((int)date('Y')+1) }}
            </div>
        </td>
    </tr>
</table>

{{-- ══════════════════ TITRE ══════════════════ --}}
<div class="bulletin-title">
    Bulletin de Notes &mdash; {{ strtoupper($sequence->label) }}
</div>

{{-- ══════════════════ INFOS ÉLÈVE ══════════════════ --}}
<table class="info-table">
    <tr>
        <td class="lbl">Élève</td>
        <td class="val" style="font-size:8.5pt;">{{ strtoupper($student->last_name) }} {{ $student->first_name }}</td>
        <td class="lbl">Classe</td>
        <td class="val">{{ $classroom->name }}</td>
    </tr>
    <tr>
        <td class="lbl">Matricule</td>
        <td style="color:#6b7280;font-size:7.5pt;padding:4pt 7pt;border:0.8pt solid #d1d5db;">{{ $student->student_code ?? '—' }}</td>
        <td class="lbl">Niveau</td>
        <td class="val">{{ $classroom->educationLevel->name ?? '—' }}</td>
    </tr>
    <tr>
        <td class="lbl">Date naiss.</td>
        <td style="color:#6b7280;font-size:7.5pt;padding:4pt 7pt;border:0.8pt solid #d1d5db;">
            {{ $student->date_of_birth ? $student->date_of_birth->format('d/m/Y') : '—' }}
        </td>
        <td class="lbl">Période</td>
        <td style="color:#6b7280;font-size:7.5pt;padding:4pt 7pt;border:0.8pt solid #d1d5db;">
            @if($sequence->start_date && $sequence->end_date)
                {{ $sequence->start_date->format('d/m/Y') }} au {{ $sequence->end_date->format('d/m/Y') }}
            @else — @endif
        </td>
    </tr>
</table>

{{-- ══════════════════ TABLEAU DES NOTES ══════════════════ --}}
<table class="notes-table">
    <thead>
        <tr>
            <th class="left" style="width:40%;">Matière</th>
            <th style="width:7%;">Coef.</th>
            <th style="width:11%;">Note</th>
            <th style="width:9%;">/ Max</th>
            <th style="width:11%;">/ 20</th>
            <th style="width:22%;">Observation</th>
        </tr>
    </thead>
    <tbody>
        @foreach($subjects as $i => $subject)
            @php
                $grade   = $grades->get($subject->id);
                $absType = $grade?->absence_type ?? null;
                if (!$absType && $grade?->absent) $absType = 'justified';
                $isAJ    = ($absType === 'justified');
                $isANJ   = ($absType === 'unjustified');
                $note    = $grade?->note ?? null;
                $noteMax = $subject->note_max > 0 ? $subject->note_max : 20;

                if ($isAJ)           { $sur20 = null; }
                elseif ($isANJ)      { $sur20 = 0.0; }
                elseif ($note !== null) { $sur20 = round($note / $noteMax * 20, 2); }
                else                 { $sur20 = null; }

                $rowBg = $i % 2 === 0 ? '#ffffff' : '#f9fafb';

                $noteColor = '#111827';
                if ($sur20 !== null) {
                    $pct = $sur20 / 20 * 100;
                    $noteColor = $pct >= 70 ? '#15803d' : ($pct >= 50 ? '#b45309' : '#dc2626');
                }
            @endphp
            <tr>
                <td class="subj" style="background:{{ $rowBg }};">{{ $subject->name }}</td>
                <td style="background:{{ $rowBg }};color:#6b7280;">{{ $subject->coefficient }}</td>

                {{-- Note brute --}}
                <td style="background:{{ $rowBg }};">
                    @if($isAJ)      <span class="aj">AJ</span>
                    @elseif($isANJ) <span class="anj">ANJ</span>
                    @elseif($note !== null) <strong style="color:#111827;">{{ number_format($note, 2) }}</strong>
                    @else           <span style="color:#9ca3af;">—</span>
                    @endif
                </td>

                {{-- / Max --}}
                <td style="background:{{ $rowBg }};color:#9ca3af;">/{{ $noteMax }}</td>

                {{-- /20 --}}
                <td style="background:{{ $rowBg }};">
                    @if($isAJ)
                        <span style="color:#9ca3af;font-size:7pt;">Exclu</span>
                    @elseif($sur20 !== null)
                        <strong style="color:{{ $noteColor }};">{{ number_format($sur20, 2) }}</strong>
                    @else
                        <span style="color:#9ca3af;">—</span>
                    @endif
                </td>

                {{-- Observation --}}
                <td style="background:{{ $rowBg }};color:#6b7280;font-size:7.5pt;">{{ $grade?->comment ?? '' }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td class="left">Total coefficients</td>
            <td style="text-align:center;">{{ $subjects->sum('coefficient') }}</td>
            <td colspan="4"></td>
        </tr>
    </tfoot>
</table>

{{-- ══════════════════ RÉSUMÉ (Moyenne / Rang / Mention) ══════════════════ --}}
<table class="resume-table">
    <tr>
        {{-- Moyenne --}}
        <td style="width:34%;">
            <div class="box box-avg" style="margin-left:0;">
                <div class="val">
                    @if($avgData) {{ number_format($avgData['avg'], 2) }}<span style="font-size:8.5pt;font-weight:normal;"> /20</span>
                    @else —
                    @endif
                </div>
                <div class="sub">Moyenne générale</div>
                @if($avgData)
                <div class="inf">{{ $avgData['nb_noted'] }} / {{ $avgData['total_sub'] }} matières</div>
                @endif
            </div>
        </td>

        {{-- Rang --}}
        <td style="width:33%;">
            <div class="box box-rank">
                <div class="val">{{ $rank }}<span style="font-size:9pt;font-weight:normal;">ème</span></div>
                <div class="sub">Rang dans la classe</div>
                <div class="inf">sur {{ $total }} élève(s)</div>
            </div>
        </td>

        {{-- Mention --}}
        <td style="width:33%;">
            @php
                $mc = '#15803d';
                if ($mention === 'Insuffisant') $mc = '#dc2626';
                elseif ($mention === 'Passable') $mc = '#b45309';
            @endphp
            <div class="box box-men" style="margin-right:0;">
                <div class="val" style="font-size:11pt;color:{{ $mc }};">{{ $mention ?? '—' }}</div>
                <div class="sub">Mention</div>
                @if($avgData)
                <div class="inf">Coeff. total : {{ $avgData['sum_coef'] }}</div>
                @endif
            </div>
        </td>
    </tr>
</table>

{{-- ══════════════════ APPRÉCIATION + SIGNATURE ══════════════════ --}}
<table class="footer-table">
    <tr>
        <td style="width:56%;">
            <span class="footer-lbl">Appréciation du directeur</span>
            <div class="footer-line"></div>
            <div class="footer-line"></div>
            <div class="footer-line" style="margin-bottom:0;"></div>
        </td>
        <td style="width:44%;">
            <span class="footer-lbl">Signature &amp; Cachet de l'établissement</span>
            <div style="font-size:7.5pt;color:#9ca3af;margin-bottom:5pt;">
                Fait à _________________________, le {{ now()->locale('fr')->isoFormat('D MMMM YYYY') }}
            </div>
            <div style="height:38pt;"></div>
        </td>
    </tr>
</table>

</body>
</html>
