@extends('layouts.app')
@section('title', 'Modifier les séquences')
@section('page-title', 'Séquences')

@section('content')

<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.75rem;">
    <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(99,102,241,.35);">
        <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
    </div>
    <div>
        <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Modifier les séquences</h1>
        <p style="font-size:.8rem;color:#64748b;margin:0;">
            <a href="{{ route('sequences.index') }}" style="color:#94a3b8;text-decoration:none;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='#94a3b8'">Séquences</a>
            <span style="margin:0 .3rem;color:#e2e8f0;">›</span>
            <span style="color:#6366f1;font-weight:600;">{{ $sequenceSetting->educationLevel->name }} — {{ $sequenceSetting->academic_year }}</span>
        </p>
    </div>
</div>

@if($errors->any())
    <div style="display:flex;align-items:flex-start;gap:.625rem;padding:.875rem 1rem;background:#fff5f5;border:1px solid #fecaca;border-radius:.875rem;margin-bottom:1.25rem;">
        <svg style="width:1rem;height:1rem;color:#dc2626;flex-shrink:0;margin-top:.1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:.2rem;">
            @foreach($errors->all() as $error)
                <li style="font-size:.8125rem;color:#dc2626;font-weight:500;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);max-width:620px;">
    <form method="POST" action="{{ route('sequences.update', $sequenceSetting) }}">
        @csrf @method('PUT')

        <div style="padding:1.5rem 1.75rem;display:flex;flex-direction:column;gap:1.25rem;">

            {{-- Infos non modifiables --}}
            <div style="padding:.875rem 1rem;background:#f8fafc;border-radius:.75rem;border:1px solid #e2e8f0;display:flex;align-items:center;gap:1.5rem;">
                <div>
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:.2rem;">Niveau</div>
                    <div style="font-size:.9rem;font-weight:700;color:#0f172a;">{{ $sequenceSetting->educationLevel->name }}</div>
                </div>
                <div>
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:.2rem;">Année</div>
                    <div style="font-size:.9rem;font-weight:700;color:#0f172a;">{{ $sequenceSetting->academic_year }}</div>
                </div>
                <div>
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:.2rem;">Nombre de séquences</div>
                    <div style="font-size:.9rem;font-weight:700;color:#6366f1;">{{ $sequenceSetting->sequences_count }}</div>
                </div>
            </div>

            {{-- Statut actif --}}
            <div style="display:flex;align-items:center;gap:.75rem;padding:.75rem 1rem;background:#fffbeb;border-radius:.75rem;border:1px solid #fde68a;">
                <label style="display:flex;align-items:center;gap:.625rem;cursor:pointer;">
                    <div style="position:relative;width:2.5rem;height:1.4rem;">
                        <input type="checkbox" name="is_active" value="1" {{ $sequenceSetting->is_active ? 'checked' : '' }}
                            style="position:absolute;opacity:0;width:0;height:0;"
                            onchange="this.parentNode.querySelector('.toggle-bg').style.background = this.checked ? '#6366f1' : '#e2e8f0'; this.parentNode.querySelector('.toggle-dot').style.left = this.checked ? '1.2rem' : '.15rem'">
                        <div class="toggle-bg" style="width:2.5rem;height:1.4rem;border-radius:9999px;background:{{ $sequenceSetting->is_active ? '#6366f1' : '#e2e8f0' }};transition:background .2s;"></div>
                        <div class="toggle-dot" style="position:absolute;top:.15rem;left:{{ $sequenceSetting->is_active ? '1.2rem' : '.15rem' }};width:1.1rem;height:1.1rem;background:#fff;border-radius:50%;box-shadow:0 1px 3px rgba(0,0,0,.2);transition:left .2s;"></div>
                    </div>
                    <span style="font-size:.8125rem;font-weight:600;color:#374151;">Paramétrage actif</span>
                </label>
            </div>

            {{-- Libellés + affectation trimestre --}}
            <div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.625rem;">
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;">Libellés &amp; affectation aux trimestres</label>
                    <span style="font-size:.7rem;color:#94a3b8;">Sélectionnez le trimestre de chaque séquence</span>
                </div>

                {{-- En-tête colonnes --}}
                <div style="display:grid;grid-template-columns:1.6rem 1fr auto auto;gap:.625rem;align-items:center;padding:.25rem .75rem;margin-bottom:.25rem;">
                    <div></div>
                    <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Libellé</div>
                    <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;text-align:center;width:9.5rem;">Trimestre</div>
                    <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;text-align:center;width:5.5rem;">Statut</div>
                </div>

                <div style="display:flex;flex-direction:column;gap:.45rem;">
                    @foreach($sequenceSetting->sequences as $seq)
                        @php
                            $seqColor   = $seq->is_open ? '#10b981' : ($seq->closed_at ? '#94a3b8' : '#6366f1');
                            $seqBg      = $seq->is_open ? '#f0fdf4' : ($seq->closed_at ? '#f8fafc' : '#eef2ff');
                            $trimValue  = old('sequences.'.$loop->index.'.trimestre', $seq->trimestre ?? 0);
                            $trimColors = [
                                1 => ['bg'=>'#eff6ff','color'=>'#1d4ed8','border'=>'#bfdbfe'],
                                2 => ['bg'=>'#f0fdf4','color'=>'#15803d','border'=>'#bbf7d0'],
                                3 => ['bg'=>'#fdf4ff','color'=>'#9333ea','border'=>'#e9d5ff'],
                            ];
                        @endphp
                        <input type="hidden" name="sequences[{{ $loop->index }}][id]" value="{{ $seq->id }}">
                        <div style="display:grid;grid-template-columns:1.6rem 1fr auto auto;gap:.625rem;align-items:center;padding:.5rem .75rem;background:{{ $seqBg }};border-radius:.65rem;border:1.5px solid #e2e8f0;">
                            {{-- Numéro séquence --}}
                            <div style="width:1.6rem;height:1.6rem;border-radius:50%;background:{{ $seqColor }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <span style="font-size:.65rem;font-weight:800;color:#fff;">{{ $seq->sequence_number }}</span>
                            </div>

                            {{-- Libellé --}}
                            <input type="text" name="sequences[{{ $loop->index }}][label]"
                                value="{{ old('sequences.'.$loop->index.'.label', $seq->label) }}" required
                                style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.8125rem;font-weight:600;color:#0f172a;outline:none;width:100%;"
                                onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.1)'"
                                onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">

                            {{-- Sélecteur trimestre --}}
                            <div style="width:9.5rem;">
                                <select name="sequences[{{ $loop->index }}][trimestre]"
                                    style="width:100%;padding:.42rem .6rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.78rem;font-weight:600;color:#374151;background:#fff;outline:none;cursor:pointer;"
                                    onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'">
                                    <option value="0" {{ $trimValue == 0 ? 'selected' : '' }} style="color:#94a3b8;">— Non assignée —</option>
                                    <option value="1" {{ $trimValue == 1 ? 'selected' : '' }} style="color:#1d4ed8;">1er Trimestre</option>
                                    <option value="2" {{ $trimValue == 2 ? 'selected' : '' }} style="color:#15803d;">2ème Trimestre</option>
                                    <option value="3" {{ $trimValue == 3 ? 'selected' : '' }} style="color:#9333ea;">3ème Trimestre</option>
                                </select>
                            </div>

                            {{-- Badge statut --}}
                            <div style="width:5.5rem;text-align:center;">
                                @if($seq->is_open)
                                    <span style="font-size:.65rem;font-weight:700;padding:.15rem .5rem;border-radius:9999px;background:#dcfce7;color:#15803d;white-space:nowrap;">OUVERTE</span>
                                @elseif($seq->closed_at)
                                    <span style="font-size:.65rem;font-weight:700;padding:.15rem .5rem;border-radius:9999px;background:#f1f5f9;color:#94a3b8;white-space:nowrap;">TERMINÉE</span>
                                @else
                                    <span style="font-size:.65rem;font-weight:700;padding:.15rem .5rem;border-radius:9999px;background:#eef2ff;color:#6366f1;white-space:nowrap;">EN ATTENTE</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Légende trimestres --}}
                <div style="display:flex;gap:.625rem;margin-top:.625rem;flex-wrap:wrap;">
                    <span style="font-size:.7rem;font-weight:600;padding:.15rem .625rem;border-radius:9999px;background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;">1er Trimestre</span>
                    <span style="font-size:.7rem;font-weight:600;padding:.15rem .625rem;border-radius:9999px;background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;">2ème Trimestre</span>
                    <span style="font-size:.7rem;font-weight:600;padding:.15rem .625rem;border-radius:9999px;background:#fdf4ff;color:#9333ea;border:1px solid #e9d5ff;">3ème Trimestre</span>
                </div>
            </div>

        </div>

        <div style="padding:1rem 1.75rem;background:#f8fafc;border-top:1px solid #f1f5f9;border-radius:0 0 1.25rem 1.25rem;display:flex;align-items:center;justify-content:space-between;gap:.75rem;">
            <a href="{{ route('sequences.index') }}"
                style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#64748b;text-decoration:none;"
                onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Annuler
            </a>
            <button type="submit"
                style="display:inline-flex;align-items:center;gap:.5rem;padding:.6rem 1.25rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;border-radius:.75rem;font-size:.875rem;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 2px 8px rgba(99,102,241,.35);"
                onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
                <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Enregistrer
            </button>
        </div>
    </form>
</div>

@endsection
