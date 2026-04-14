@extends('layouts.app')
@section('title', 'Paramètres de l\'établissement')
@section('page-title', 'Paramètres')

@section('content')
<div style="max-width:620px;">

    <div style="margin-bottom:1.5rem;">
        <h1 style="font-size:1.375rem;font-weight:800;color:#0f172a;margin:0 0 .25rem;">Paramètres de l'établissement</h1>
        <p style="font-size:.875rem;color:#64748b;margin:0;">Nom et logo utilisés sur les cartes scolaires.</p>
    </div>

    @if(session('status'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.75rem;padding:.875rem 1rem;margin-bottom:1.25rem;font-size:.875rem;color:#15803d;font-weight:500;">
        {{ session('status') }}
    </div>
    @endif

    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;padding:1.75rem;box-shadow:0 1px 8px rgba(0,0,0,.05);">

        <form method="POST" action="{{ route('org.settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Nom --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                    Nom de l'établissement
                </label>
                <input type="text" name="name" value="{{ old('name', $org->name) }}"
                    style="width:100%;padding:.625rem .875rem;border:1.5px solid {{ $errors->has('name') ? '#f87171' : '#e2e8f0' }};border-radius:.75rem;font-size:.875rem;color:#0f172a;outline:none;box-sizing:border-box;">
                @error('name')<p style="color:#ef4444;font-size:.775rem;margin:.35rem 0 0;">{{ $message }}</p>@enderror
            </div>

            {{-- Logo actuel --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                    Logo de l'établissement
                </label>

                @if($org->logo_url)
                <div style="display:flex;align-items:center;gap:1rem;padding:.875rem;background:#f8fafc;border-radius:.875rem;border:1px solid #e2e8f0;margin-bottom:.75rem;">
                    <img src="{{ $org->logo_url }}" alt="Logo" style="height:4rem;width:auto;object-fit:contain;border-radius:.5rem;background:#fff;padding:.25rem;border:1px solid #e2e8f0;">
                    <div style="flex:1;">
                        <p style="font-size:.8125rem;font-weight:600;color:#374151;margin:0 0 .25rem;">Logo actuel</p>
                        <p style="font-size:.75rem;color:#94a3b8;margin:0;">Téléversez un nouveau fichier pour le remplacer.</p>
                    </div>
                    <form method="POST" action="{{ route('org.settings.logo.destroy') }}" onsubmit="return confirm('Supprimer le logo ?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="padding:.375rem .75rem;background:#fff;border:1.5px solid #fca5a5;border-radius:.625rem;color:#ef4444;font-size:.775rem;font-weight:600;cursor:pointer;">
                            Supprimer
                        </button>
                    </form>
                </div>
                @endif

                <input type="file" name="logo" accept="image/*" id="logo-input"
                    style="display:none;" onchange="previewLogo(this)">
                <label for="logo-input" style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1rem;background:#f8fafc;border:1.5px dashed #cbd5e1;border-radius:.75rem;cursor:pointer;font-size:.8125rem;font-weight:600;color:#64748b;">
                    <svg style="width:.9rem;height:.9rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Choisir un fichier image
                </label>
                <span id="logo-name" style="margin-left:.75rem;font-size:.8rem;color:#64748b;"></span>
                <img id="logo-preview" src="" alt="" style="display:none;margin-top:.75rem;height:5rem;width:auto;object-fit:contain;border-radius:.5rem;border:1px solid #e2e8f0;background:#f8fafc;padding:.25rem;">
                @error('logo')<p style="color:#ef4444;font-size:.775rem;margin:.35rem 0 0;">{{ $message }}</p>@enderror
                <p style="font-size:.75rem;color:#94a3b8;margin:.5rem 0 0;">PNG, JPG ou SVG · Max 2 Mo · Fond transparent recommandé</p>
            </div>

            {{-- Durée de l'année scolaire --}}
            @php
                $months = ['1'=>'Janvier','2'=>'Février','3'=>'Mars','4'=>'Avril','5'=>'Mai','6'=>'Juin',
                           '7'=>'Juillet','8'=>'Août','9'=>'Septembre','10'=>'Octobre','11'=>'Novembre','12'=>'Décembre'];
                $startM = old('school_year_start_month', $org->school_year_start_month ?? 9);
                $endM   = old('school_year_end_month',   $org->school_year_end_month   ?? 6);
            @endphp
            <div style="margin-bottom:1.25rem;padding:1.25rem;background:#fffbeb;border:1.5px solid #fde68a;border-radius:1rem;">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.875rem;">
                    <svg style="width:1rem;height:1rem;color:#d97706;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span style="font-size:.875rem;font-weight:700;color:#92400e;">Durée de l'année scolaire</span>
                </div>
                <p style="font-size:.775rem;color:#b45309;margin:0 0 1rem;">Ces mois servent à calculer le total annuel des frais mensuels (ex : transport, cantine).</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div>
                        <label style="display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Mois de début <span style="color:#ef4444;">*</span></label>
                        <select name="school_year_start_month"
                            style="width:100%;padding:.625rem .875rem;border:1.5px solid {{ $errors->has('school_year_start_month') ? '#f87171' : '#fde68a' }};border-radius:.75rem;font-size:.875rem;color:#0f172a;outline:none;background:#fff;box-sizing:border-box;">
                            @foreach($months as $num => $name)
                                <option value="{{ $num }}" {{ $startM == $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('school_year_start_month')<p style="color:#ef4444;font-size:.775rem;margin:.3rem 0 0;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label style="display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Mois de fin <span style="color:#ef4444;">*</span></label>
                        <select name="school_year_end_month"
                            style="width:100%;padding:.625rem .875rem;border:1.5px solid {{ $errors->has('school_year_end_month') ? '#f87171' : '#fde68a' }};border-radius:.75rem;font-size:.875rem;color:#0f172a;outline:none;background:#fff;box-sizing:border-box;">
                            @foreach($months as $num => $name)
                                <option value="{{ $num }}" {{ $endM == $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('school_year_end_month')<p style="color:#ef4444;font-size:.775rem;margin:.3rem 0 0;">{{ $message }}</p>@enderror
                    </div>
                </div>
                @php
                    $sM = (int)$startM; $eM = (int)$endM;
                    $nbMois = ($eM >= $sM) ? ($eM - $sM + 1) : (12 - $sM + 1 + $eM);
                @endphp
                <p style="font-size:.775rem;color:#b45309;margin:.75rem 0 0;">
                    → Soit <strong>{{ $nbMois }} mois</strong> d'année scolaire (de {{ $months[(string)$sM] }} à {{ $months[(string)$eM] }}).
                </p>
            </div>

            <div style="padding-top:.75rem;border-top:1px solid #f1f5f9;display:flex;justify-content:flex-end;">
                <button type="submit"
                    style="padding:.625rem 1.5rem;background:linear-gradient(135deg,#10b981,#059669);border:none;border-radius:.875rem;color:#fff;font-size:.875rem;font-weight:700;cursor:pointer;box-shadow:0 2px 8px rgba(16,185,129,.3);">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewLogo(input) {
    var file = input.files[0];
    if (!file) return;
    document.getElementById('logo-name').textContent = file.name;
    var reader = new FileReader();
    reader.onload = function(e) {
        var img = document.getElementById('logo-preview');
        img.src = e.target.result;
        img.style.display = 'block';
    };
    reader.readAsDataURL(file);
}
</script>
@endsection
