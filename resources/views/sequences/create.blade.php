@extends('layouts.app')
@section('title', 'Nouveau paramétrage séquences')
@section('page-title', 'Séquences')

@section('content')

<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.75rem;">
    <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(99,102,241,.35);">
        <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
    </div>
    <div>
        <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Nouveau paramétrage des séquences</h1>
        <p style="font-size:.8rem;color:#64748b;margin:0;">
            <a href="{{ route('sequences.index') }}" style="color:#94a3b8;text-decoration:none;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='#94a3b8'">Séquences</a>
            <span style="margin:0 .3rem;color:#e2e8f0;">›</span>
            <span style="color:#6366f1;font-weight:600;">Nouveau</span>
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
    <form method="POST" action="{{ route('sequences.store') }}">
        @csrf
        <div style="padding:1.75rem;display:flex;flex-direction:column;gap:1.5rem;">

            {{-- Niveau + Année --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Niveau scolaire <span style="color:#ef4444;">*</span></label>
                    <select name="education_level_id" required
                        style="width:100%;padding:.65rem .875rem;border:1.5px solid {{ $errors->has('education_level_id') ? '#fca5a5' : '#e2e8f0' }};border-radius:.75rem;font-size:.9rem;font-weight:600;color:#0f172a;outline:none;box-sizing:border-box;background:#fff;cursor:pointer;"
                        onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.12)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                        <option value="">Choisir un niveau...</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}" {{ old('education_level_id') == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Année académique <span style="color:#ef4444;">*</span></label>
                    <select name="academic_year" required
                        style="width:100%;padding:.65rem .875rem;border:1.5px solid {{ $errors->has('academic_year') ? '#fca5a5' : '#e2e8f0' }};border-radius:.75rem;font-size:.9rem;font-weight:600;color:#0f172a;outline:none;box-sizing:border-box;background:#fff;cursor:pointer;"
                        onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.12)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ old('academic_year', $years[1] ?? '') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Nombre de séquences --}}
            <div>
                <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Nombre de séquences <span style="color:#ef4444;">*</span></label>
                <div style="display:flex;align-items:center;gap:.875rem;">
                    <input type="number" name="sequences_count" id="seqCount"
                        value="{{ old('sequences_count', 6) }}" min="1" max="12" required
                        style="width:6rem;padding:.65rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:1rem;font-weight:800;color:#6366f1;outline:none;text-align:center;transition:border-color .15s;"
                        onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.12)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'"
                        oninput="updatePreview()">
                    <p style="font-size:.8125rem;color:#64748b;margin:0;">séquence(s) par année académique</p>
                </div>
                <p style="font-size:.72rem;color:#94a3b8;margin:.4rem 0 0;">Habituellement 6 séquences (2 par trimestre) ou 4 (1 par semestre)</p>
            </div>

            {{-- Aperçu des séquences générées --}}
            <div>
                <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.625rem;">Aperçu des séquences qui seront créées</label>
                <div id="preview" style="display:flex;flex-wrap:wrap;gap:.5rem;"></div>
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
                Créer le paramétrage
            </button>
        </div>
    </form>
</div>

<script>
function updatePreview() {
    const n = parseInt(document.getElementById('seqCount').value) || 0;
    const container = document.getElementById('preview');
    container.innerHTML = '';
    for (let i = 1; i <= n && i <= 12; i++) {
        const chip = document.createElement('span');
        chip.style.cssText = 'display:inline-flex;align-items:center;gap:.35rem;padding:.3rem .75rem;background:#eef2ff;border:1.5px solid #c7d2fe;border-radius:9999px;font-size:.78rem;font-weight:700;color:#4f46e5;';
        chip.innerHTML = '<span style="width:1.2rem;height:1.2rem;border-radius:50%;background:#6366f1;display:inline-flex;align-items:center;justify-content:center;font-size:.65rem;color:#fff;font-weight:800;">' + i + '</span>Séquence ' + i;
        container.appendChild(chip);
    }
    if (n === 0) {
        container.innerHTML = '<span style="font-size:.8rem;color:#94a3b8;font-style:italic;">Entrez un nombre de séquences</span>';
    }
}
updatePreview();
</script>

@endsection
