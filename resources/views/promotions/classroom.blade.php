@extends('layouts.app')
@section('title', 'Résultats annuels — ' . $classroom->name)
@section('page-title', 'Promotions')

@section('content')
<div style="max-width:1100px;">

    {{-- Breadcrumb --}}
    <div style="display:flex;align-items:center;gap:.5rem;font-size:.8rem;color:#94a3b8;margin-bottom:1.25rem;flex-wrap:wrap;">
        <a href="{{ route('promotions.index') }}" style="color:#94a3b8;text-decoration:none;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='#94a3b8'">Promotions</a>
        <span>›</span>
        <span style="color:#374151;font-weight:600;">{{ $classroom->name }} — {{ $setting->academic_year }}</span>
    </div>

    {{-- En-tête --}}
    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;">
        <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(245,158,11,.35);">
            <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </div>
        <div style="flex:1;">
            <h1 style="font-size:1.2rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Résultats annuels — {{ $classroom->name }}</h1>
            <p style="font-size:.8rem;color:#64748b;margin:0;">{{ $setting->educationLevel?->name }} · Année {{ $setting->academic_year }} · {{ count($rows) }} élève(s)</p>
        </div>
    </div>

    @if(session('status'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.75rem;padding:.875rem 1rem;margin-bottom:1.25rem;font-size:.875rem;color:#15803d;font-weight:500;">
        {{ session('status') }}
    </div>
    @endif

    @if($errors->any())
    <div style="background:#fff5f5;border:1px solid #fecaca;border-radius:.75rem;padding:.875rem 1rem;margin-bottom:1.25rem;">
        @foreach($errors->all() as $error)
            <p style="font-size:.8rem;color:#dc2626;margin:.15rem 0;">{{ $error }}</p>
        @endforeach
    </div>
    @endif

    {{-- Tableau résultats --}}
    <form method="POST" action="{{ route('promotions.save', [$setting, $classroom]) }}">
        @csrf
        <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);margin-bottom:1.25rem;">
            <div style="padding:.875rem 1.25rem;background:linear-gradient(135deg,#0f172a,#1e293b);display:flex;align-items:center;justify-content:space-between;">
                <span style="font-size:.9rem;font-weight:700;color:#fff;">Résultats & Décisions de promotion</span>
                <button type="submit"
                    style="display:inline-flex;align-items:center;gap:.5rem;padding:.45rem 1rem;background:linear-gradient(135deg,#f59e0b,#d97706);border:none;border-radius:.625rem;font-size:.8rem;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 2px 6px rgba(245,158,11,.4);">
                    <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Enregistrer les décisions
                </button>
            </div>

            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;min-width:750px;">
                    <thead>
                        <tr style="background:#f8fafc;">
                            <th style="padding:.625rem .875rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b;text-align:left;border-bottom:1px solid #e2e8f0;">Rang</th>
                            <th style="padding:.625rem .875rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b;text-align:left;border-bottom:1px solid #e2e8f0;">Élève</th>
                            @if(!empty($seqsByTrim[1]))
                            <th style="padding:.625rem .875rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#1d4ed8;text-align:center;border-bottom:1px solid #e2e8f0;background:#eff6ff;">T1 /20</th>
                            @endif
                            @if(!empty($seqsByTrim[2]))
                            <th style="padding:.625rem .875rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#15803d;text-align:center;border-bottom:1px solid #e2e8f0;background:#f0fdf4;">T2 /20</th>
                            @endif
                            @if(!empty($seqsByTrim[3]))
                            <th style="padding:.625rem .875rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#9333ea;text-align:center;border-bottom:1px solid #e2e8f0;background:#fdf4ff;">T3 /20</th>
                            @endif
                            <th style="padding:.625rem .875rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#0f172a;text-align:center;border-bottom:1px solid #e2e8f0;">Moy. Annuelle</th>
                            <th style="padding:.625rem .875rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b;text-align:center;border-bottom:1px solid #e2e8f0;">Mention</th>
                            <th style="padding:.625rem .875rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b;text-align:center;border-bottom:1px solid #e2e8f0;">Décision</th>
                            <th style="padding:.625rem .875rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b;text-align:left;border-bottom:1px solid #e2e8f0;">Remarque</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $i => $row)
                        @php
                            $promotion = $row['promotion'];
                            $avgAnnual = $row['avg_annual'];
                            $decision  = $promotion->decision;
                            $rowBg     = match($decision) {
                                'admis'      => '#f0fdf4',
                                'redoublant' => '#fff7ed',
                                'exclus'     => '#fff5f5',
                                default      => ($i % 2 === 0 ? '#fff' : '#f8fafc'),
                            };
                        @endphp
                        <tr style="background:{{ $rowBg }};border-bottom:1px solid #f1f5f9;">
                            {{-- Rang --}}
                            <td style="padding:.625rem .875rem;text-align:center;">
                                @php $rank = $row['rank']; @endphp
                                @if($rank === 1)
                                    <span style="display:inline-flex;align-items:center;justify-content:center;width:1.6rem;height:1.6rem;border-radius:50%;background:linear-gradient(135deg,#fbbf24,#f59e0b);font-size:.7rem;font-weight:800;color:#fff;">1</span>
                                @elseif($rank === 2)
                                    <span style="display:inline-flex;align-items:center;justify-content:center;width:1.6rem;height:1.6rem;border-radius:50%;background:linear-gradient(135deg,#94a3b8,#64748b);font-size:.7rem;font-weight:800;color:#fff;">2</span>
                                @elseif($rank === 3)
                                    <span style="display:inline-flex;align-items:center;justify-content:center;width:1.6rem;height:1.6rem;border-radius:50%;background:linear-gradient(135deg,#d97706,#b45309);font-size:.7rem;font-weight:800;color:#fff;">3</span>
                                @else
                                    <span style="font-size:.8rem;font-weight:700;color:#94a3b8;">{{ $rank }}</span>
                                @endif
                            </td>

                            {{-- Élève --}}
                            <td style="padding:.625rem .875rem;">
                                <input type="hidden" name="decisions[{{ $i }}][student_id]" value="{{ $row['student']->id }}">
                                <div style="font-size:.875rem;font-weight:700;color:#0f172a;">{{ strtoupper($row['student']->last_name) }} {{ $row['student']->first_name }}</div>
                                @if($row['student']->student_code)
                                <div style="font-size:.7rem;color:#94a3b8;">{{ $row['student']->student_code }}</div>
                                @endif
                            </td>

                            {{-- T1 --}}
                            @if(!empty($seqsByTrim[1]))
                            <td style="padding:.625rem .875rem;text-align:center;background:rgba(239,246,255,.5);">
                                @if($row['avg_t1'] !== null)
                                    <span style="font-size:.875rem;font-weight:700;color:{{ $row['avg_t1'] >= 10 ? '#1d4ed8' : '#dc2626' }};">{{ number_format($row['avg_t1'], 2) }}</span>
                                @else
                                    <span style="color:#cbd5e1;font-size:.8rem;">—</span>
                                @endif
                            </td>
                            @endif

                            {{-- T2 --}}
                            @if(!empty($seqsByTrim[2]))
                            <td style="padding:.625rem .875rem;text-align:center;background:rgba(240,253,244,.5);">
                                @if($row['avg_t2'] !== null)
                                    <span style="font-size:.875rem;font-weight:700;color:{{ $row['avg_t2'] >= 10 ? '#15803d' : '#dc2626' }};">{{ number_format($row['avg_t2'], 2) }}</span>
                                @else
                                    <span style="color:#cbd5e1;font-size:.8rem;">—</span>
                                @endif
                            </td>
                            @endif

                            {{-- T3 --}}
                            @if(!empty($seqsByTrim[3]))
                            <td style="padding:.625rem .875rem;text-align:center;background:rgba(253,244,255,.5);">
                                @if($row['avg_t3'] !== null)
                                    <span style="font-size:.875rem;font-weight:700;color:{{ $row['avg_t3'] >= 10 ? '#9333ea' : '#dc2626' }};">{{ number_format($row['avg_t3'], 2) }}</span>
                                @else
                                    <span style="color:#cbd5e1;font-size:.8rem;">—</span>
                                @endif
                            </td>
                            @endif

                            {{-- Moyenne annuelle --}}
                            <td style="padding:.625rem .875rem;text-align:center;">
                                @if($avgAnnual !== null)
                                    <span style="font-size:1rem;font-weight:800;color:{{ $avgAnnual >= 10 ? '#059669' : '#dc2626' }};">
                                        {{ number_format($avgAnnual, 2) }}
                                    </span>
                                    <div style="font-size:.65rem;color:#94a3b8;">/20</div>
                                @else
                                    <span style="color:#cbd5e1;font-size:.8rem;">—</span>
                                @endif
                            </td>

                            {{-- Mention --}}
                            <td style="padding:.625rem .875rem;text-align:center;">
                                @if($row['mention'])
                                @php
                                    $mentionColor = match($row['mention']) {
                                        'Excellent'   => ['bg'=>'#dcfce7','color'=>'#15803d'],
                                        'Très Bien'   => ['bg'=>'#dbeafe','color'=>'#1d4ed8'],
                                        'Bien'        => ['bg'=>'#e0f2fe','color'=>'#0369a1'],
                                        'Assez Bien'  => ['bg'=>'#fef3c7','color'=>'#92400e'],
                                        'Passable'    => ['bg'=>'#fff7ed','color'=>'#9a3412'],
                                        default       => ['bg'=>'#fee2e2','color'=>'#b91c1c'],
                                    };
                                @endphp
                                <span style="font-size:.7rem;font-weight:700;padding:.2rem .5rem;border-radius:9999px;background:{{ $mentionColor['bg'] }};color:{{ $mentionColor['color'] }};white-space:nowrap;">
                                    {{ $row['mention'] }}
                                </span>
                                @else
                                <span style="color:#cbd5e1;font-size:.8rem;">—</span>
                                @endif
                            </td>

                            {{-- Décision --}}
                            <td style="padding:.5rem .875rem;text-align:center;">
                                <select name="decisions[{{ $i }}][decision]"
                                    style="padding:.375rem .625rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.775rem;font-weight:700;outline:none;cursor:pointer;background:#fff;min-width:8rem;"
                                    onchange="updateRowStyle(this)"
                                    onfocus="this.style.borderColor='#f59e0b'" onblur="this.style.borderColor='#e2e8f0'">
                                    <option value="pending" {{ $promotion->decision === 'pending' ? 'selected' : '' }} style="color:#94a3b8;">⏳ En attente</option>
                                    <option value="admis" {{ $promotion->decision === 'admis' ? 'selected' : '' }} style="color:#15803d;">✅ Admis</option>
                                    <option value="redoublant" {{ $promotion->decision === 'redoublant' ? 'selected' : '' }} style="color:#d97706;">🔁 Redoublant</option>
                                    <option value="exclus" {{ $promotion->decision === 'exclus' ? 'selected' : '' }} style="color:#dc2626;">❌ Exclu</option>
                                </select>
                            </td>

                            {{-- Remarque --}}
                            <td style="padding:.5rem .875rem;">
                                <input type="text" name="decisions[{{ $i }}][note]"
                                    value="{{ old('decisions.'.$i.'.note', $promotion->note) }}"
                                    placeholder="Remarque..."
                                    style="width:100%;min-width:120px;padding:.375rem .625rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.775rem;color:#374151;outline:none;"
                                    onfocus="this.style.borderColor='#f59e0b'" onblur="this.style.borderColor='#e2e8f0'">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Bouton enregistrer bas de page --}}
        <div style="display:flex;justify-content:flex-end;margin-bottom:1.5rem;">
            <button type="submit"
                style="display:inline-flex;align-items:center;gap:.5rem;padding:.65rem 1.5rem;background:linear-gradient(135deg,#f59e0b,#d97706);border:none;border-radius:.875rem;font-size:.9rem;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 4px 12px rgba(245,158,11,.35);">
                <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Enregistrer les décisions
            </button>
        </div>
    </form>

    {{-- Transfert vers niveau supérieur --}}
    @php
        $admisCount = collect($rows)->where('promotion.decision', 'admis')->where('promotion.is_transferred', false)->count();
    @endphp
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);">
        <div style="padding:.875rem 1.25rem;background:linear-gradient(135deg,#059669,#047857);display:flex;align-items:center;gap:.75rem;">
            <svg style="width:1.1rem;height:1.1rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
            <span style="font-size:.9rem;font-weight:700;color:#fff;">Transfert vers le niveau supérieur</span>
        </div>
        <div style="padding:1.25rem 1.5rem;">
            @if($admisCount === 0)
            <p style="font-size:.875rem;color:#64748b;margin:0;">
                Aucun élève "Admis" non encore transféré. Enregistrez d'abord les décisions de promotion.
            </p>
            @elseif($nextLevelClassrooms->isEmpty())
            <p style="font-size:.875rem;color:#64748b;margin:0;">
                Aucune classe disponible pour le transfert. Créez des classes pour le niveau supérieur.
            </p>
            @else
            <p style="font-size:.875rem;color:#374151;margin:0 0 1rem;">
                <strong style="color:#059669;">{{ $admisCount }} élève(s) admis</strong> prêt(s) à être transféré(s) vers une nouvelle classe.
            </p>
            <form method="POST" action="{{ route('promotions.transfer', [$setting, $classroom]) }}"
                onsubmit="return confirm('Transférer {{ $admisCount }} élève(s) admis vers la classe sélectionnée ? Cette action modifiera leur classe actuelle.')">
                @csrf
                <div style="display:flex;align-items:center;gap:.875rem;flex-wrap:wrap;">
                    <select name="new_classroom_id" required
                        style="padding:.55rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;font-weight:600;color:#374151;background:#fff;outline:none;min-width:200px;"
                        onfocus="this.style.borderColor='#059669'" onblur="this.style.borderColor='#e2e8f0'">
                        <option value="">— Choisir une classe —</option>
                        @foreach($nextLevelClassrooms as $cls)
                        <option value="{{ $cls->id }}">{{ $cls->name }} ({{ $cls->educationLevel?->name }})</option>
                        @endforeach
                    </select>
                    <button type="submit"
                        style="display:inline-flex;align-items:center;gap:.5rem;padding:.55rem 1.25rem;background:linear-gradient(135deg,#059669,#047857);border:none;border-radius:.75rem;font-size:.875rem;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 2px 8px rgba(5,150,105,.35);">
                        <svg style="width:.8rem;height:.8rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7"/></svg>
                        Transférer les admis
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>

</div>

<script>
function updateRowStyle(select) {
    const row = select.closest('tr');
    const val = select.value;
    const colors = {
        admis:      '#f0fdf4',
        redoublant: '#fff7ed',
        exclus:     '#fff5f5',
        pending:    '#fff',
    };
    row.style.background = colors[val] || '#fff';
}
</script>
@endsection
