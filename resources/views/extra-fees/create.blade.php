@extends('layouts.app')
@section('title', 'Nouveau frais')
@section('page-title', 'Nouveau frais')

@section('content')
<div style="max-width:560px;">
    <div style="margin-bottom:1.25rem;">
        <a href="{{ route('extra-fees.index') }}" style="color:#f59e0b;font-size:.8125rem;font-weight:600;text-decoration:none;">← Retour aux frais</a>
    </div>
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;padding:1.75rem;box-shadow:0 1px 8px rgba(0,0,0,.05);">
        <h2 style="font-size:1.125rem;font-weight:800;color:#0f172a;margin:0 0 1.5rem;">Nouveau type de frais</h2>
        <form method="POST" action="{{ route('extra-fees.store') }}">
            @csrf
            <div style="margin-bottom:1.125rem;">
                <label style="display:block;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Intitulé <span style="color:#ef4444;">*</span></label>
                <input type="text" name="label" value="{{ old('label') }}" placeholder="ex: Fournitures, Tenue, Transport, Cantine…"
                    style="width:100%;padding:.625rem .875rem;border:1.5px solid {{ $errors->has('label') ? '#f87171' : '#e2e8f0' }};border-radius:.75rem;font-size:.875rem;color:#0f172a;outline:none;box-sizing:border-box;">
                @error('label')<p style="color:#ef4444;font-size:.775rem;margin:.3rem 0 0;">{{ $message }}</p>@enderror
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-bottom:1.125rem;">
                <div>
                    <label style="display:block;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Montant (FCFA) <span style="color:#ef4444;">*</span></label>
                    <input type="number" name="amount" value="{{ old('amount', 0) }}" min="0" step="0.01"
                        style="width:100%;padding:.625rem .875rem;border:1.5px solid {{ $errors->has('amount') ? '#f87171' : '#e2e8f0' }};border-radius:.75rem;font-size:.875rem;outline:none;box-sizing:border-box;">
                    @error('amount')<p style="color:#ef4444;font-size:.775rem;margin:.3rem 0 0;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label style="display:block;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Fréquence <span style="color:#ef4444;">*</span></label>
                    <select name="frequency" style="width:100%;padding:.625rem .875rem;border:1.5px solid {{ $errors->has('frequency') ? '#f87171' : '#e2e8f0' }};border-radius:.75rem;font-size:.875rem;outline:none;background:#fff;box-sizing:border-box;">
                        <option value="annual"  {{ old('frequency', 'annual') === 'annual'  ? 'selected' : '' }}>📅 Toute l'année</option>
                        <option value="monthly" {{ old('frequency') === 'monthly' ? 'selected' : '' }}>🗓️ Par mois</option>
                    </select>
                    @error('frequency')<p style="color:#ef4444;font-size:.775rem;margin:.3rem 0 0;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label style="display:block;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Ordre d'affichage</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                        style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;outline:none;box-sizing:border-box;">
                </div>
            </div>
            <div style="margin-bottom:1.125rem;">
                <label style="display:block;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.4rem;">Niveau concerné</label>
                <select name="education_level_id" style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;color:#0f172a;outline:none;background:#fff;box-sizing:border-box;">
                    <option value="">— Tous les niveaux —</option>
                    @foreach($levels as $level)
                    <option value="{{ $level->id }}" {{ old('education_level_id') == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                    @endforeach
                </select>
                <p style="font-size:.75rem;color:#94a3b8;margin:.4rem 0 0;">Vide = applicable à tous les niveaux.</p>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
                <label style="display:flex;align-items:center;gap:.75rem;padding:.875rem;background:#f8fafc;border-radius:.875rem;border:1.5px solid #e2e8f0;cursor:pointer;">
                    <input type="checkbox" name="is_payable_in_parts" value="1" checked style="width:1rem;height:1rem;accent-color:#f59e0b;">
                    <div>
                        <p style="font-size:.8125rem;font-weight:700;color:#374151;margin:0;">Paiement partiel</p>
                        <p style="font-size:.725rem;color:#94a3b8;margin:0;">Autoriser les versements partiels</p>
                    </div>
                </label>
                <label style="display:flex;align-items:center;gap:.75rem;padding:.875rem;background:#f8fafc;border-radius:.875rem;border:1.5px solid #e2e8f0;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" checked style="width:1rem;height:1rem;accent-color:#f59e0b;">
                    <div>
                        <p style="font-size:.8125rem;font-weight:700;color:#374151;margin:0;">Actif</p>
                        <p style="font-size:.725rem;color:#94a3b8;margin:0;">Visible dans les paiements</p>
                    </div>
                </label>
                <label style="display:flex;align-items:center;gap:.75rem;padding:.875rem;background:#fffbeb;border-radius:.875rem;border:1.5px solid #fde68a;cursor:pointer;">
                    <input type="checkbox" name="is_optional" value="1" {{ old('is_optional') ? 'checked' : '' }} style="width:1rem;height:1rem;accent-color:#f59e0b;">
                    <div>
                        <p style="font-size:.8125rem;font-weight:700;color:#92400e;margin:0;">Facultatif</p>
                        <p style="font-size:.725rem;color:#b45309;margin:0;">Non coché = Obligatoire</p>
                    </div>
                </label>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:.75rem;">
                <a href="{{ route('extra-fees.index') }}" style="padding:.625rem 1.25rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.875rem;font-size:.875rem;font-weight:600;color:#64748b;text-decoration:none;">Annuler</a>
                <button type="submit" style="padding:.625rem 1.5rem;background:linear-gradient(135deg,#f59e0b,#d97706);border:none;border-radius:.875rem;color:#fff;font-size:.875rem;font-weight:700;cursor:pointer;box-shadow:0 2px 8px rgba(245,158,11,.3);">Créer</button>
            </div>
        </form>
    </div>
</div>
@endsection