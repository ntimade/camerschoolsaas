@extends('layouts.app')
@section('title', 'Séquences')
@section('page-title', 'Séquences')

@section('content')

@php
    $m = (int) date('n');
    $y = (int) date('Y');
    $currentYear = ($m >= 9 ? $y : $y - 1) . '-' . ($m >= 9 ? $y + 1 : $y);
@endphp

{{-- En-tête --}}
<div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.75rem;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(99,102,241,.35);">
            <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
        </div>
        <div>
            <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Paramétrage des séquences</h1>
            <p style="font-size:.8rem;color:#64748b;margin:0;">Définir le nombre de séquences par niveau et gérer les périodes de composition</p>
        </div>
    </div>
    <a href="{{ route('sequences.create') }}"
        style="display:inline-flex;align-items:center;gap:.5rem;padding:.6rem 1.25rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;border-radius:.75rem;font-size:.875rem;font-weight:700;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(99,102,241,.35);"
        onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Nouveau paramétrage
    </a>
</div>

@if($errors->any())
    <div style="display:flex;align-items:flex-start;gap:.625rem;padding:.875rem 1rem;background:#fff5f5;border:1px solid #fecaca;border-radius:.875rem;margin-bottom:1.25rem;">
        <svg style="width:1rem;height:1rem;color:#dc2626;flex-shrink:0;margin-top:.1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <ul style="margin:0;padding:0;list-style:none;">
            @foreach($errors->all() as $error)
                <li style="font-size:.8125rem;color:#dc2626;font-weight:500;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php $hasAnything = $levels->some(fn($l) => $l->sequenceSettings->count() > 0); @endphp

@if(!$hasAnything)
    <div style="text-align:center;padding:4rem 2rem;background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;">
        <div style="width:4rem;height:4rem;border-radius:1.25rem;background:linear-gradient(135deg,#eef2ff,#e0e7ff);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <svg style="width:2rem;height:2rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
        </div>
        <h3 style="font-size:1rem;font-weight:700;color:#1e293b;margin-bottom:.5rem;">Aucun paramétrage de séquences</h3>
        <p style="font-size:.85rem;color:#94a3b8;margin-bottom:1.5rem;">Configurez le nombre de séquences par niveau pour commencer.</p>
        <a href="{{ route('sequences.create') }}"
            style="display:inline-flex;align-items:center;gap:.5rem;padding:.6rem 1.25rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:.75rem;font-size:.875rem;font-weight:700;color:#fff;text-decoration:none;">
            <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Créer le premier paramétrage
        </a>
    </div>
@else
    @foreach($levels as $level)
        @if($level->sequenceSettings->count() > 0)
            <div style="margin-bottom:2rem;">
                {{-- Titre du niveau --}}
                <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:.875rem;">
                    <div style="width:2rem;height:2rem;border-radius:.5rem;background:#eef2ff;display:flex;align-items:center;justify-content:center;">
                        <svg style="width:1rem;height:1rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h2 style="font-size:.9375rem;font-weight:800;color:#0f172a;margin:0;">{{ $level->name }}</h2>
                </div>

                <div style="display:flex;flex-direction:column;gap:1rem;">
                    @foreach($level->sequenceSettings as $setting)
                        @php
                            $openSeq = $setting->sequences->firstWhere('is_open', true);
                            $isCurrent = $setting->academic_year === $currentYear;
                        @endphp
                        <div style="background:#fff;border-radius:1.25rem;border:1.5px solid {{ $isCurrent ? '#a5b4fc' : '#e2e8f0' }};box-shadow:0 1px 3px rgba(0,0,0,.05);overflow:hidden;">

                            {{-- Header du paramétrage --}}
                            <div style="padding:1rem 1.25rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;background:{{ $isCurrent ? '#f5f3ff' : '#f8fafc' }};border-bottom:1px solid {{ $isCurrent ? '#ddd6fe' : '#f1f5f9' }};">
                                <div style="display:flex;align-items:center;gap:.75rem;">
                                    <span style="font-size:.8125rem;font-weight:700;color:{{ $isCurrent ? '#4f46e5' : '#475569' }};">
                                        {{ $setting->academic_year }}
                                    </span>
                                    @if($isCurrent)
                                        <span style="display:inline-flex;align-items:center;padding:.15rem .55rem;border-radius:9999px;font-size:.65rem;font-weight:700;background:#ddd6fe;color:#5b21b6;">ANNÉE EN COURS</span>
                                    @endif
                                    <span style="font-size:.8rem;color:#64748b;">— {{ $setting->sequences_count }} séquence(s)</span>
                                    @if($openSeq)
                                        <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .6rem;border-radius:9999px;font-size:.7rem;font-weight:700;background:#dcfce7;color:#16a34a;">
                                            <span style="width:.45rem;height:.45rem;border-radius:50%;background:#16a34a;display:inline-block;animation:pulse 2s infinite;"></span>
                                            {{ $openSeq->label }} ouverte
                                        </span>
                                    @endif
                                </div>
                                <div style="display:flex;align-items:center;gap:.5rem;">
                                    <a href="{{ route('sequences.edit', $setting) }}"
                                        style="display:inline-flex;align-items:center;gap:.3rem;padding:.3rem .75rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#64748b;text-decoration:none;"
                                        onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                                        <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Modifier libellés
                                    </a>
                                    <form method="POST" action="{{ route('sequences.destroy', $setting) }}" onsubmit="return confirm('Supprimer ce paramétrage et toutes ses séquences ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            style="display:inline-flex;align-items:center;gap:.3rem;padding:.3rem .75rem;background:#fff5f5;border:1.5px solid #fecaca;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#dc2626;cursor:pointer;"
                                            onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fff5f5'">
                                            <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Liste des séquences --}}
                            <div style="padding:.75rem 1.25rem 1rem;">
                                <div style="display:flex;flex-direction:column;gap:.5rem;">
                                    @foreach($setting->sequences as $seq)
                                        @php
                                            $seqBg     = $seq->is_open ? '#f0fdf4' : ($seq->closed_at ? '#f8fafc' : '#fffbeb');
                                            $seqBorder = $seq->is_open ? '#bbf7d0' : ($seq->closed_at ? '#e2e8f0' : '#fde68a');
                                            $seqColor  = $seq->is_open ? '#15803d' : ($seq->closed_at ? '#94a3b8' : '#b45309');
                                            $seqTag    = $seq->is_open ? 'OUVERTE' : ($seq->closed_at ? 'TERMINÉE' : 'EN ATTENTE');
                                        @endphp
                                        <div style="display:flex;align-items:center;gap:.75rem;padding:.625rem .875rem;background:{{ $seqBg }};border:1.5px solid {{ $seqBorder }};border-radius:.75rem;">

                                            {{-- Numéro + label --}}
                                            <div style="width:1.75rem;height:1.75rem;border-radius:50%;background:{{ $seqColor }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                                <span style="font-size:.7rem;font-weight:800;color:#fff;">{{ $seq->sequence_number }}</span>
                                            </div>
                                            <div style="flex:1;min-width:0;">
                                                <div style="font-size:.8125rem;font-weight:700;color:#0f172a;">{{ $seq->label }}</div>
                                                @if($seq->start_date || $seq->end_date)
                                                    <div style="font-size:.72rem;color:#64748b;margin-top:.1rem;">
                                                        @if($seq->start_date)
                                                            Du {{ $seq->start_date->format('d/m/Y') }}
                                                        @endif
                                                        @if($seq->end_date)
                                                            au {{ $seq->end_date->format('d/m/Y') }}
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Statut --}}
                                            <span style="font-size:.65rem;font-weight:700;padding:.15rem .5rem;border-radius:9999px;background:{{ $seqColor }}22;color:{{ $seqColor }};white-space:nowrap;">
                                                {{ $seqTag }}
                                            </span>

                                            {{-- Actions --}}
                                            <div style="display:flex;align-items:center;gap:.375rem;flex-shrink:0;">
                                                @if(!$seq->is_open)
                                                    {{-- Bouton Ouvrir --}}
                                                    <button type="button"
                                                        onclick="openModal({{ $seq->id }}, '{{ addslashes($seq->label) }}', '{{ $seq->start_date?->format('Y-m-d') ?? '' }}', '{{ $seq->end_date?->format('Y-m-d') ?? '' }}')"
                                                        style="display:inline-flex;align-items:center;gap:.3rem;padding:.3rem .75rem;background:linear-gradient(135deg,#10b981,#34d399);border:none;border-radius:.5rem;font-size:.72rem;font-weight:700;color:#fff;cursor:pointer;">
                                                        <svg style="width:.65rem;height:.65rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                        Ouvrir
                                                    </button>
                                                @else
                                                    {{-- Bouton Fermer --}}
                                                    <form method="POST" action="{{ route('sequences.close', $seq) }}">
                                                        @csrf
                                                        <button type="submit"
                                                            style="display:inline-flex;align-items:center;gap:.3rem;padding:.3rem .75rem;background:#fee2e2;border:1.5px solid #fecaca;border-radius:.5rem;font-size:.72rem;font-weight:700;color:#dc2626;cursor:pointer;"
                                                            onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee2e2'">
                                                            <svg style="width:.65rem;height:.65rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9 10h6v4H9z"/></svg>
                                                            Fermer
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>

                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
@endif

{{-- Modal: Ouvrir une séquence --}}
<div id="openModal" style="display:none;position:fixed;inset:0;z-index:200;align-items:center;justify-content:center;">
    <div style="position:absolute;inset:0;background:rgba(15,23,42,.5);backdrop-filter:blur(4px);" onclick="closeModal()"></div>
    <div style="position:relative;width:100%;max-width:460px;margin:1rem;background:#fff;border-radius:1.25rem;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="padding:1.25rem 1.5rem;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-bottom:1px solid #bbf7d0;display:flex;align-items:center;gap:.75rem;">
            <div style="width:2.25rem;height:2.25rem;border-radius:.625rem;background:#10b981;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:1.1rem;height:1.1rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div style="font-size:.9375rem;font-weight:800;color:#0f172a;">Ouvrir la période de composition</div>
                <div id="modalSeqLabel" style="font-size:.8rem;color:#16a34a;font-weight:600;"></div>
            </div>
        </div>
        <form id="openForm" method="POST">
            @csrf
            <div style="padding:1.5rem;display:flex;flex-direction:column;gap:1rem;">
                <p style="font-size:.8125rem;color:#64748b;margin:0;">Définissez optionnellement les dates de début et fin de cette période de composition.</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.875rem;">
                    <div>
                        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.4rem;">Date de début</label>
                        <input type="date" name="start_date" id="modalStartDate"
                            style="width:100%;padding:.6rem .875rem;border:1.5px solid #e2e8f0;border-radius:.65rem;font-size:.85rem;color:#0f172a;outline:none;box-sizing:border-box;"
                            onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.12)'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                    </div>
                    <div>
                        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.4rem;">Date de fin</label>
                        <input type="date" name="end_date" id="modalEndDate"
                            style="width:100%;padding:.6rem .875rem;border:1.5px solid #e2e8f0;border-radius:.65rem;font-size:.85rem;color:#0f172a;outline:none;box-sizing:border-box;"
                            onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.12)'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                    </div>
                </div>
                <div style="padding:.75rem;background:#f0fdf4;border-radius:.625rem;border:1px solid #bbf7d0;">
                    <p style="font-size:.78rem;color:#166534;margin:0;">
                        <strong>Note :</strong> L'ouverture de cette séquence fermera automatiquement toute autre séquence ouverte pour ce niveau/année.
                    </p>
                </div>
            </div>
            <div style="padding:1rem 1.5rem;background:#f8fafc;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:flex-end;gap:.625rem;">
                <button type="button" onclick="closeModal()"
                    style="padding:.5rem 1rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.65rem;font-size:.8125rem;font-weight:600;color:#64748b;cursor:pointer;"
                    onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                    Annuler
                </button>
                <button type="submit"
                    style="padding:.5rem 1.25rem;background:linear-gradient(135deg,#10b981,#34d399);border:none;border-radius:.65rem;font-size:.8125rem;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 2px 8px rgba(16,185,129,.3);"
                    onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
                    Ouvrir la séquence
                </button>
            </div>
        </form>
    </div>
</div>

<style>
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: .4; }
}
</style>
<script>
function openModal(seqId, label, startDate, endDate) {
    document.getElementById('openForm').action = '/sequences/' + seqId + '/open';
    document.getElementById('modalSeqLabel').textContent = label;
    document.getElementById('modalStartDate').value = startDate || '';
    document.getElementById('modalEndDate').value = endDate || '';
    const modal = document.getElementById('openModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeModal() {
    document.getElementById('openModal').style.display = 'none';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});
</script>

@endsection
