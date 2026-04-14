@extends('layouts.app')
@section('title', 'Nouveau paramétrage des frais')

@section('content')

<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.75rem;">
    <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(16,185,129,.35);">
        <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
    </div>
    <div>
        <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Nouveau paramétrage des frais</h1>
        <p style="font-size:.8rem;color:#64748b;margin:0;">
            <a href="{{ route('fee-settings.index') }}" style="color:#94a3b8;text-decoration:none;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='#94a3b8'">Frais scolaires</a>
            <span style="margin:0 .3rem;color:#e2e8f0;">›</span>
            <span style="color:#10b981;font-weight:600;">Nouveau</span>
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

<div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);max-width:700px;">
    <form method="POST" action="{{ route('fee-settings.store') }}" id="feeForm">
        @csrf

        <div style="padding:1.75rem;display:flex;flex-direction:column;gap:1.5rem;">

            {{-- Niveau + Année --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Niveau scolaire <span style="color:#ef4444;">*</span></label>
                    <select name="education_level_id" required
                        style="width:100%;padding:.65rem .875rem;border:1.5px solid {{ $errors->has('education_level_id') ? '#fca5a5' : '#e2e8f0' }};border-radius:.75rem;font-size:.9rem;font-weight:600;color:#0f172a;outline:none;box-sizing:border-box;background:#fff;cursor:pointer;"
                        onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.12)'"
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
                        onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.12)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ old('academic_year', $years[1] ?? '') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Frais inscription + Pension --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Frais d'inscription (FCFA) <span style="color:#ef4444;">*</span></label>
                    <input type="number" name="inscription_fee" value="{{ old('inscription_fee', 0) }}" min="0" step="500"
                        style="width:100%;padding:.65rem .875rem;border:1.5px solid {{ $errors->has('inscription_fee') ? '#fca5a5' : '#e2e8f0' }};border-radius:.75rem;font-size:.9375rem;font-weight:700;color:#10b981;outline:none;box-sizing:border-box;transition:border-color .15s;"
                        onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.12)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'" required>
                    <p style="font-size:.72rem;color:#94a3b8;margin:.3rem 0 0;">Tarif fixe payé une seule fois</p>
                </div>
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Pension totale annuelle (FCFA) <span style="color:#ef4444;">*</span></label>
                    <input type="number" name="pension_total" id="pensionTotal" value="{{ old('pension_total', 0) }}" min="0" step="1000"
                        style="width:100%;padding:.65rem .875rem;border:1.5px solid {{ $errors->has('pension_total') ? '#fca5a5' : '#e2e8f0' }};border-radius:.75rem;font-size:.9375rem;font-weight:700;color:#6366f1;outline:none;box-sizing:border-box;transition:border-color .15s;"
                        onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.12)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none';recalcAmounts()" required>
                    <p style="font-size:.72rem;color:#94a3b8;margin:.3rem 0 0;">Sera fragmenté en tranches</p>
                </div>
            </div>

            {{-- Nombre de tranches --}}
            <div>
                <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Nombre de tranches <span style="color:#ef4444;">*</span></label>
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <input type="number" name="pension_tranches_count" id="tranchesCount" value="{{ old('pension_tranches_count', 3) }}" min="1" max="12"
                        style="width:6rem;padding:.65rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.9375rem;font-weight:700;color:#0f172a;outline:none;text-align:center;transition:border-color .15s;"
                        onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.12)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'" oninput="updateTranches()" required>
                    <p style="font-size:.8rem;color:#64748b;margin:0;">tranche(s) — La somme des pourcentages doit être <strong>= 100%</strong></p>
                </div>
            </div>

            {{-- Tableau des tranches dynamique --}}
            <div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;">
                    <label style="font-size:.8rem;font-weight:700;color:#374151;">Détail des tranches <span style="color:#ef4444;">*</span></label>
                    <span id="sumPct" style="font-size:.8rem;font-weight:700;padding:.2rem .6rem;border-radius:.5rem;background:#fef9ee;color:#d97706;">Σ = 0%</span>
                </div>
                <div style="border:1.5px solid #e2e8f0;border-radius:.875rem;overflow:hidden;">
                    <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:0;padding:.5rem 1rem;background:#f8fafc;border-bottom:1px solid #f1f5f9;">
                        <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;">Libellé</span>
                        <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;">Pourcentage</span>
                        <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;">Montant (auto)</span>
                        <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;">Échéance</span>
                    </div>
                    <div id="tranchesContainer"></div>
                </div>
            </div>

        </div>

        <div style="padding:1rem 1.75rem;background:#f8fafc;border-top:1px solid #f1f5f9;border-radius:0 0 1.25rem 1.25rem;display:flex;align-items:center;justify-content:space-between;gap:.75rem;">
            <a href="{{ route('fee-settings.index') }}"
                style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#64748b;text-decoration:none;"
                onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Annuler
            </a>
            <button type="submit"
                style="display:inline-flex;align-items:center;gap:.5rem;padding:.6rem 1.25rem;background:linear-gradient(135deg,#10b981,#34d399);border:none;border-radius:.75rem;font-size:.875rem;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 2px 8px rgba(16,185,129,.35);"
                onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
                <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Créer le paramétrage
            </button>
        </div>

    </form>
</div>

<script>
const defaultLabels = ['1ère tranche','2ème tranche','3ème tranche','4ème tranche','5ème tranche','6ème tranche','7ème tranche','8ème tranche','9ème tranche','10ème tranche','11ème tranche','12ème tranche'];

function getPensionTotal() {
    return parseFloat(document.getElementById('pensionTotal').value) || 0;
}

function updateTranches() {
    const n = parseInt(document.getElementById('tranchesCount').value) || 1;
    const container = document.getElementById('tranchesContainer');
    const pension = getPensionTotal();
    // Répartition équitable : chaque tranche = 100/n, la dernière absorbe le reste
    const basePct = Math.floor(100 / n * 100) / 100;
    const lastPct = Math.round((100 - basePct * (n - 1)) * 100) / 100;
    container.innerHTML = '';
    for (let i = 0; i < n; i++) {
        const pct = i === n - 1 ? lastPct : basePct;
        const amt = Math.round(pension * pct / 100);
        const row = document.createElement('div');
        row.style.cssText = 'display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:0;padding:.625rem 1rem;border-top:1px solid #f1f5f9;align-items:center;';
        row.innerHTML =
            '<input type="text" name="tranches[' + i + '][label]" value="' + defaultLabels[i] + '" required ' +
            'style="padding:.4rem .625rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.8rem;font-weight:600;color:#0f172a;outline:none;width:90%;" ' +
            'onfocus="this.style.borderColor=\'#10b981\'" onblur="this.style.borderColor=\'#e2e8f0\'">' +
            '<div style="display:flex;align-items:center;gap:.25rem;">' +
            '<input type="number" name="tranches[' + i + '][percentage]" value="' + pct + '" min="0.01" max="100" step="0.01" required ' +
            'style="width:4.5rem;padding:.4rem .5rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.8rem;font-weight:700;color:#6366f1;text-align:center;outline:none;" ' +
            'onfocus="this.style.borderColor=\'#10b981\'" onblur="this.style.borderColor=\'#e2e8f0\';recalcAmounts()" oninput="recalcAmounts()">' +
            '<span style="font-size:.8rem;color:#94a3b8;">%</span></div>' +
            '<span class="tranche-amt" style="font-size:.8rem;font-weight:700;color:#10b981;">' + amt.toLocaleString('fr-FR') + ' FCFA</span>' +
            '<input type="date" name="tranches[' + i + '][due_date]" ' +
            'style="padding:.4rem .5rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.75rem;color:#374151;outline:none;" ' +
            'onfocus="this.style.borderColor=\'#10b981\'" onblur="this.style.borderColor=\'#e2e8f0\'">';
        container.appendChild(row);
    }
    recalcAmounts();
}

function recalcAmounts() {
    const pension = getPensionTotal();
    const pctInputs = document.querySelectorAll('[name^="tranches["][name$="[percentage]"]');
    const amtSpans = document.querySelectorAll('.tranche-amt');
    let sum = 0;
    pctInputs.forEach((inp, i) => {
        const pct = parseFloat(inp.value) || 0;
        sum += pct;
        if (amtSpans[i]) {
            const amt = Math.round(pension * pct / 100);
            amtSpans[i].textContent = amt.toLocaleString('fr-FR') + ' FCFA';
        }
    });
    const sumEl = document.getElementById('sumPct');
    sumEl.textContent = 'Σ = ' + Math.round(sum * 100) / 100 + '%';
    if (Math.abs(sum - 100) < 0.01) {
        sumEl.style.background = '#f0fdf4';
        sumEl.style.color = '#15803d';
    } else {
        sumEl.style.background = '#fef9ee';
        sumEl.style.color = '#d97706';
    }
}

document.getElementById('pensionTotal').addEventListener('input', recalcAmounts);
updateTranches();
</script>

@endsection