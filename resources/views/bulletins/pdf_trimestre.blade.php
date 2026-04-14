<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

@page {
    margin: 18mm 20mm 16mm 20mm;
    size: A4 portrait;
}

html, body {
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 8pt;
    color: #1a202c;
    background: #fff;
    width: 100%;
}

/* Un élève = une page */
.page { page-break-after: always; }
.page:last-child { page-break-after: avoid; }

/* En-tête */
.header-table { width:100%; border-collapse:collapse; margin-bottom:6pt; border-bottom:2.5pt solid #f59e0b; }
.header-table td { vertical-align:middle; }

/* Titre */
.bul-title {
    text-align:center; padding:5pt 10pt; margin-bottom:7pt;
    background:#f59e0b; color:#fff;
    font-size:10pt; font-weight:bold;
    letter-spacing:0.06em; text-transform:uppercase;
    border-radius:4pt;
}

/* Tableau infos élève */
.info-table { width:100%; border-collapse:collapse; margin-bottom:6pt; font-size:7.5pt; }
.info-table td { padding:3.5pt 6pt; border:0.8pt solid #d1d5db; vertical-align:middle; }
.info-table .lbl { font-weight:bold; color:#4b5563; background:#f9fafb; width:16%; white-space:nowrap; }
.info-table .val { font-weight:600; color:#111827; width:34%; }

/* Tableau notes trimestriel à 7 colonnes */
.notes-table { width:100%; border-collapse:collapse; margin-bottom:6pt; font-size:7.5pt; }
.notes-table th {
    padding:4pt 2.5pt; font-size:6.5pt; font-weight:bold;
    text-transform:uppercase; color:#fff; text-align:center;
    border:0.8pt solid #d97706;
}
.notes-table th.left { text-align:left; padding-left:5pt; }
.notes-table td { padding:3pt 2.5pt; font-size:7.5pt; border:0.8pt solid #e5e7eb; text-align:center; vertical-align:middle; }
.notes-table td.subj { text-align:left; padding-left:5pt; font-weight:600; color:#1f2937; }

/* Badges absence */
.aj  { font-size:6pt; color:#1d4ed8; font-weight:bold; background:#dbeafe; padding:0.5pt 2pt; border-radius:2pt; }
.anj { font-size:6pt; color:#dc2626; font-weight:bold; background:#fee2e2; padding:0.5pt 2pt; border-radius:2pt; }

/* Résumé */
.resume-table { width:100%; border-collapse:collapse; margin-bottom:7pt; }
.resume-table td { vertical-align:top; padding:0; }
.box { padding:5pt 6pt; border-radius:5pt; text-align:center; margin:0 1.5pt; }
.box .val { font-size:12pt; font-weight:bold; line-height:1.1; }
.box .sub { font-size:6pt; text-transform:uppercase; letter-spacing:0.04em; margin-top:2pt; }
.box .inf { font-size:5.5pt; color:#9ca3af; margin-top:1pt; }

/* Pied de page */
.footer-table { width:100%; border-collapse:collapse; }
.footer-table td { border:0.8pt solid #e5e7eb; padding:5pt 6pt; vertical-align:top; font-size:7.5pt; }
.footer-lbl { font-weight:bold; color:#6b7280; font-size:6.5pt; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:3pt; display:block; }
.footer-line { border-bottom:0.5pt solid #e5e7eb; height:12pt; margin-bottom:3pt; }
</style>
</head>
<body>

@foreach($bulletins as $data)
@php
    $student    = $data['student'];
    $cls        = $data['classroom'];
    $subjects   = $data['subjects'];
    $gradesSeq1 = $data['gradesSeq1'];
    $gradesSeq2 = $data['gradesSeq2'];
    $avgSeq1    = $data['avgSeq1'];
    $avgSeq2    = $data['avgSeq2'];
    $avgTrim    = $data['avgTrim'];
    $rank       = $data['rank'];
    $total      = $data['total'];
    $mention    = $data['mention'];
    $org        = $data['org'];

    // couleur dynamique selon note /20
    $noteCol = function($v) {
        if ($v === null) return '#9ca3af';
        $pct = $v / 20 * 100;
        return $pct >= 70 ? '#15803d' : ($pct >= 50 ? '#b45309' : '#dc2626');
    };
@endphp
<div class="page">

    {{-- ── En-tête ── --}}
    <table class="header-table">
        <tr>
            <td style="width:50pt;">
                @if($org->logo ?? null)
                    <img src="{{ public_path('storage/' . $org->logo) }}" style="width:44pt;height:44pt;object-fit:contain;" />
                @else
                    <div style="width:44pt;height:44pt;background:#f59e0b;border-radius:6pt;text-align:center;line-height:44pt;color:#fff;font-size:18pt;font-weight:bold;">
                        {{ strtoupper(substr($org->name,0,1)) }}
                    </div>
                @endif
            </td>
            <td style="text-align:center;">
                <div style="font-size:11.5pt;font-weight:bold;color:#111827;text-transform:uppercase;letter-spacing:0.05em;">{{ $org->name }}</div>
                <div style="font-size:7pt;color:#6b7280;margin-top:2pt;">
                    {{ ucfirst($org->sector ?? '') }}
                    @if($org->subsystem) &mdash; {{ ucfirst($org->subsystem) }} @endif
                </div>
                <div style="font-size:6.5pt;color:#9ca3af;margin-top:1pt;">République du Cameroun</div>
            </td>
            <td style="width:78pt;text-align:right;">
                <div style="display:inline-block;font-size:7pt;font-weight:bold;color:#92400e;border:1pt solid #fde68a;border-radius:4pt;padding:3pt 5pt;background:#fffbeb;">
                    {{ $setting->academic_year ?? '' }}
                </div>
            </td>
        </tr>
    </table>

    {{-- ── Titre ── --}}
    <div class="bul-title">
        Bulletin Trimestriel — Trimestre {{ $trimestre }} — {{ strtoupper($cls->name) }}
    </div>

    {{-- ── Infos élève ── --}}
    <table class="info-table">
        <tr>
            <td class="lbl">Élève</td>
            <td class="val" style="font-size:8pt;">{{ strtoupper($student->last_name) }} {{ $student->first_name }}</td>
            <td class="lbl">Classe</td>
            <td class="val">{{ $cls->name }} — {{ $cls->educationLevel->name ?? '' }}</td>
        </tr>
        <tr>
            <td class="lbl">Matricule</td>
            <td style="color:#6b7280;font-size:7pt;padding:3.5pt 6pt;border:0.8pt solid #d1d5db;">{{ $student->student_code ?? '—' }}</td>
            <td class="lbl">Séquences</td>
            <td style="color:#6b7280;font-size:7pt;padding:3.5pt 6pt;border:0.8pt solid #d1d5db;">{{ $seq1->label }} + {{ $seq2->label }}</td>
        </tr>
    </table>

    {{-- ── Tableau des notes (7 colonnes) ── --}}
    <table class="notes-table">
        <thead>
            {{-- Ligne 1 : en-têtes groupés --}}
            <tr>
                <th class="left" style="background:#78350f;border-color:#78350f;width:34%;">Matière</th>
                <th style="background:#78350f;border-color:#78350f;width:7%;">Coef.</th>
                <th colspan="2" style="background:#4f46e5;border-color:#4338ca;width:21%;">{{ $seq1->label }}</th>
                <th colspan="2" style="background:#7c3aed;border-color:#6d28d9;width:21%;">{{ $seq2->label }}</th>
                <th style="background:#b45309;border-color:#92400e;width:17%;">Moy. Trim.</th>
            </tr>
            {{-- Ligne 2 : sous-colonnes --}}
            <tr>
                <th class="left" style="background:#f9fafb;border:0.8pt solid #e5e7eb;font-size:6pt;color:#6b7280;padding:2.5pt 2.5pt 2.5pt 5pt;"></th>
                <th style="background:#f9fafb;border:0.8pt solid #e5e7eb;font-size:6pt;color:#6b7280;padding:2.5pt;"></th>
                <th style="background:#eef2ff;border:0.8pt solid #c7d2fe;font-size:6pt;color:#4338ca;padding:2.5pt;width:10.5%;">Note brute</th>
                <th style="background:#eef2ff;border:0.8pt solid #c7d2fe;font-size:6pt;color:#4338ca;padding:2.5pt;width:10.5%;">/20</th>
                <th style="background:#f5f3ff;border:0.8pt solid #ddd6fe;font-size:6pt;color:#6d28d9;padding:2.5pt;width:10.5%;">Note brute</th>
                <th style="background:#f5f3ff;border:0.8pt solid #ddd6fe;font-size:6pt;color:#6d28d9;padding:2.5pt;width:10.5%;">/20</th>
                <th style="background:#fffbeb;border:0.8pt solid #fde68a;font-size:6pt;color:#92400e;padding:2.5pt;">/20</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subjects as $i => $subject)
                @php
                    $g1   = $gradesSeq1->get($subject->id);
                    $g2   = $gradesSeq2->get($subject->id);
                    $max  = $subject->note_max > 0 ? $subject->note_max : 20;

                    // Séq1
                    $abs1 = $g1?->absence_type ?? (($g1?->absent) ? 'justified' : null);
                    $n1   = $g1?->note ?? null;
                    $s1   = $abs1 === 'justified' ? null : ($abs1 === 'unjustified' ? 0.0 : ($n1 !== null ? round($n1/$max*20,2) : null));

                    // Séq2
                    $abs2 = $g2?->absence_type ?? (($g2?->absent) ? 'justified' : null);
                    $n2   = $g2?->note ?? null;
                    $s2   = $abs2 === 'justified' ? null : ($abs2 === 'unjustified' ? 0.0 : ($n2 !== null ? round($n2/$max*20,2) : null));

                    // Moy. trimestrielle de la matière
                    $moyMat = null;
                    if ($s1 !== null && $s2 !== null)   { $moyMat = round(($s1+$s2)/2,2); }
                    elseif ($s1 !== null)                { $moyMat = $s1; }
                    elseif ($s2 !== null)                { $moyMat = $s2; }

                    $rowBg = $i % 2 === 0 ? '#ffffff' : '#f9fafb';
                @endphp
                <tr>
                    <td class="subj" style="background:{{ $rowBg }};">{{ $subject->name }}</td>
                    <td style="background:{{ $rowBg }};color:#6b7280;">{{ $subject->coefficient }}</td>

                    {{-- Séq1 brute --}}
                    <td style="background:{{ $rowBg }};border-color:#c7d2fe;">
                        @if($abs1 === 'justified') <span class="aj">AJ</span>
                        @elseif($abs1 === 'unjustified') <span class="anj">ANJ</span>
                        @elseif($n1 !== null) <strong>{{ number_format($n1,2) }}</strong>
                        @else <span style="color:#9ca3af;">—</span> @endif
                    </td>
                    {{-- Séq1 /20 --}}
                    <td style="background:{{ $rowBg }};border-color:#c7d2fe;">
                        @if($s1 !== null) <strong style="color:{{ $noteCol($s1) }};">{{ number_format($s1,2) }}</strong>
                        @else <span style="color:#9ca3af;">@if($abs1==='justified')Exclu@else—@endif</span> @endif
                    </td>

                    {{-- Séq2 brute --}}
                    <td style="background:{{ $rowBg }};border-color:#ddd6fe;">
                        @if($abs2 === 'justified') <span class="aj">AJ</span>
                        @elseif($abs2 === 'unjustified') <span class="anj">ANJ</span>
                        @elseif($n2 !== null) <strong>{{ number_format($n2,2) }}</strong>
                        @else <span style="color:#9ca3af;">—</span> @endif
                    </td>
                    {{-- Séq2 /20 --}}
                    <td style="background:{{ $rowBg }};border-color:#ddd6fe;">
                        @if($s2 !== null) <strong style="color:{{ $noteCol($s2) }};">{{ number_format($s2,2) }}</strong>
                        @else <span style="color:#9ca3af;">@if($abs2==='justified')Exclu@else—@endif</span> @endif
                    </td>

                    {{-- Moy. trim. matière --}}
                    <td style="background:#fffbeb;border-color:#fde68a;font-weight:bold;">
                        @if($moyMat !== null) <span style="color:{{ $noteCol($moyMat) }};">{{ number_format($moyMat,2) }}</span>
                        @else <span style="color:#9ca3af;">—</span> @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ── Résumé trimestriel ── --}}
    <table class="resume-table">
        <tr>
            {{-- Moy Séq1 --}}
            <td style="width:20%;">
                <div class="box" style="background:#eef2ff;border:1pt solid #c7d2fe;margin-left:0;">
                    <div class="val" style="color:#4338ca;">{{ $avgSeq1 ? number_format($avgSeq1['avg'],2) : '—' }}</div>
                    <div class="sub" style="color:#6366f1;">Moy. {{ $seq1->label }}</div>
                </div>
            </td>
            {{-- Moy Séq2 --}}
            <td style="width:20%;">
                <div class="box" style="background:#f5f3ff;border:1pt solid #ddd6fe;">
                    <div class="val" style="color:#6d28d9;">{{ $avgSeq2 ? number_format($avgSeq2['avg'],2) : '—' }}</div>
                    <div class="sub" style="color:#7c3aed;">Moy. {{ $seq2->label }}</div>
                </div>
            </td>
            {{-- Moy trimestrielle --}}
            <td style="width:25%;">
                @php $avgColor = $noteCol($avgTrim); @endphp
                <div class="box" style="background:#fffbeb;border:1.5pt solid #fbbf24;">
                    <div class="val" style="font-size:14pt;color:{{ $avgColor }};">
                        {{ $avgTrim !== null ? number_format($avgTrim,2) : '—' }}
                        <span style="font-size:8pt;font-weight:normal;"> /20</span>
                    </div>
                    <div class="sub" style="color:#b45309;">Moyenne trimestrielle</div>
                </div>
            </td>
            {{-- Rang --}}
            <td style="width:17%;">
                <div class="box" style="background:#fffbeb;border:1pt solid #fde68a;">
                    <div class="val" style="color:#92400e;">{{ $rank }}<span style="font-size:8pt;font-weight:normal;">/{{ $total }}</span></div>
                    <div class="sub" style="color:#d97706;">Rang</div>
                </div>
            </td>
            {{-- Mention --}}
            <td style="width:18%;">
                @php
                    $mc = '#15803d';
                    if ($mention === 'Insuffisant') $mc = '#dc2626';
                    elseif ($mention === 'Passable') $mc = '#b45309';
                @endphp
                <div class="box" style="background:#f0fdf4;border:1pt solid #bbf7d0;margin-right:0;">
                    <div class="val" style="font-size:10pt;color:{{ $mc }};">{{ $mention ?? '—' }}</div>
                    <div class="sub" style="color:#16a34a;">Mention</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ── Pied de page ── --}}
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
                <div style="font-size:7pt;color:#9ca3af;margin-bottom:5pt;">
                    Fait à _________________________, le {{ now()->format('d/m/Y') }}
                </div>
                <div style="height:36pt;"></div>
            </td>
        </tr>
    </table>

</div>
@endforeach

</body>
</html>
