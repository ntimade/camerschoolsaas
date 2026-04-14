@extends('layouts.app')
@section('title', 'Promotions & Passage de classe')
@section('page-title', 'Promotions')

@section('content')
<div style="max-width:980px;">

    {{-- En-tête --}}
    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.75rem;flex-wrap:wrap;">
        <div style="width:3rem;height:3rem;border-radius:.875rem;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(245,158,11,.35);">
            <svg style="width:1.4rem;height:1.4rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
        </div>
        <div style="flex:1;">
            <h1 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 .2rem;">Promotions & Passage de classe</h1>
            <p style="font-size:.8rem;color:#64748b;margin:0;">Gérez le bouclage d'année : résultats, décisions et transfert vers le niveau supérieur</p>
        </div>
        {{-- Bouton transfert individuel --}}
        <a href="{{ route('students.index') }}"
            style="display:inline-flex;align-items:center;gap:.5rem;padding:.55rem 1.1rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.875rem;font-size:.8125rem;font-weight:700;color:#374151;text-decoration:none;box-shadow:0 1px 3px rgba(0,0,0,.06);"
            onmouseover="this.style.borderColor='#6366f1';this.style.color='#6366f1'" onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#374151'">
            <svg style="width:.85rem;height:.85rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
            Transfert individuel d'élève
        </a>
    </div>

    @if(session('status'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.75rem;padding:.875rem 1rem;margin-bottom:1.25rem;font-size:.875rem;color:#15803d;font-weight:500;display:flex;align-items:center;gap:.5rem;">
        <svg style="width:1rem;height:1rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        {{ session('status') }}
    </div>
    @endif

    @if($settings->isEmpty())
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;padding:3rem;text-align:center;box-shadow:0 1px 6px rgba(0,0,0,.04);">
        <div style="width:3.5rem;height:3.5rem;background:#fef3c7;border-radius:1rem;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <svg style="width:1.5rem;height:1.5rem;color:#f59e0b;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p style="font-size:1rem;font-weight:700;color:#0f172a;margin:0 0 .5rem;">Aucun paramétrage de séquences</p>
        <p style="font-size:.875rem;color:#64748b;margin:0 0 1.5rem;">Créez d'abord un paramétrage de séquences pour pouvoir gérer les promotions.</p>
        <a href="{{ route('sequences.index') }}" style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:.875rem;color:#fff;font-size:.875rem;font-weight:700;text-decoration:none;">
            Aller aux séquences
        </a>
    </div>
    @else

    @php $grouped = $settings->groupBy(fn($s) => $s->educationLevel?->name ?? 'Inconnu'); @endphp

    @foreach($grouped as $levelName => $levelSettings)
    <div style="margin-bottom:1.5rem;">
        {{-- Titre du niveau --}}
        <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:.75rem;">
            <div style="height:1px;flex:1;background:#e2e8f0;"></div>
            <span style="font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;white-space:nowrap;">{{ $levelName }}</span>
            <div style="height:1px;flex:1;background:#e2e8f0;"></div>
        </div>

        @foreach($levelSettings as $setting)
        @php
            $seqs = $setting->sequences;
            $trimCount = $seqs->where('trimestre', '>', 0)->groupBy('trimestre')->count();
            $hasTrimAssignment = $trimCount > 0;

            // Récupérer les classes de ce niveau
            $classrooms = \App\Models\Classroom::where('organization_id', auth()->user()->organization_id)
                ->where('education_level_id', $setting->education_level_id)
                ->where('is_active', true)
                ->withCount('students')
                ->orderBy('name')
                ->get();

            // Récupérer toutes les classes de l'organisation pour le transfert cible
            $allClassrooms = \App\Models\Classroom::where('organization_id', auth()->user()->organization_id)
                ->where('is_active', true)
                ->with('educationLevel')
                ->orderBy('name')
                ->get();
        @endphp

        <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);margin-bottom:1rem;">
            {{-- En-tête setting --}}
            <div style="padding:.875rem 1.25rem;background:linear-gradient(135deg,#fef3c7,#fde68a);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem;">
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <span style="font-size:.9375rem;font-weight:800;color:#92400e;">Année {{ $setting->academic_year }}</span>
                    @if($hasTrimAssignment)
                    <span style="font-size:.7rem;font-weight:700;background:#dcfce7;color:#15803d;padding:.15rem .5rem;border-radius:999px;">{{ $trimCount }} trimestre(s) ✓</span>
                    @else
                    <span style="font-size:.7rem;font-weight:700;background:#fef9c3;color:#b45309;padding:.15rem .5rem;border-radius:999px;">Trimestres non assignés</span>
                    @endif
                </div>
                @if(!$hasTrimAssignment)
                <a href="{{ route('sequences.edit', $setting) }}" style="display:inline-flex;align-items:center;gap:.35rem;padding:.35rem .8rem;background:#fff;border:1.5px solid #f59e0b;border-radius:.625rem;font-size:.75rem;font-weight:700;color:#b45309;text-decoration:none;">
                    <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Assigner les trimestres d'abord
                </a>
                @endif
            </div>

            @if($classrooms->isEmpty())
            <div style="padding:1rem 1.25rem;font-size:.85rem;color:#94a3b8;font-style:italic;">
                Aucune classe active pour ce niveau.
            </div>
            @else
            {{-- Une carte par classe --}}
            <div style="padding:1rem 1.25rem;display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1rem;">
                @foreach($classrooms as $classroom)
                @php
                    // Compter les admis non transférés pour cette classe + setting
                    $admisCount = \App\Models\StudentPromotion::where('sequence_setting_id', $setting->id)
                        ->where('decision', 'admis')
                        ->where('is_transferred', false)
                        ->whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id))
                        ->count();
                    $totalDecided = \App\Models\StudentPromotion::where('sequence_setting_id', $setting->id)
                        ->where('decision', '!=', 'pending')
                        ->whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id))
                        ->count();
                @endphp
                <div style="border:1.5px solid #e2e8f0;border-radius:1rem;overflow:hidden;background:#f8fafc;">
                    {{-- Titre classe --}}
                    <div style="padding:.75rem 1rem;background:linear-gradient(135deg,#0f172a,#1e293b);display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:.9rem;font-weight:800;color:#fff;">{{ $classroom->name }}</div>
                            <div style="font-size:.7rem;color:#94a3b8;">{{ $classroom->students_count }} élève(s)</div>
                        </div>
                        @if($admisCount > 0)
                        <span style="font-size:.7rem;font-weight:700;background:#dcfce7;color:#15803d;padding:.2rem .6rem;border-radius:999px;white-space:nowrap;">
                            {{ $admisCount }} admis
                        </span>
                        @elseif($totalDecided > 0)
                        <span style="font-size:.7rem;font-weight:700;background:#f0fdf4;color:#16a34a;padding:.2rem .6rem;border-radius:999px;">
                            ✓ Tous transférés
                        </span>
                        @else
                        <span style="font-size:.7rem;font-weight:600;background:#f1f5f9;color:#94a3b8;padding:.2rem .6rem;border-radius:999px;">
                            En attente
                        </span>
                        @endif
                    </div>

                    <div style="padding:.875rem 1rem;display:flex;flex-direction:column;gap:.625rem;">
                        {{-- Voir résultats --}}
                        <a href="{{ route('promotions.classroom', [$setting, $classroom]) }}"
                            style="display:flex;align-items:center;gap:.5rem;padding:.5rem .875rem;background:#fff;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8rem;font-weight:700;color:#374151;text-decoration:none;"
                            onmouseover="this.style.borderColor='#f59e0b';this.style.color='#b45309'" onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#374151'">
                            <svg style="width:.8rem;height:.8rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            Voir résultats & décisions
                        </a>

                        {{-- Bouclage d'année : choisir la classe cible + transférer --}}
                        @if($admisCount > 0 && !$allClassrooms->isEmpty())
                        <form method="POST" action="{{ route('promotions.bulk-transfer', [$setting, $classroom]) }}"
                            onsubmit="return confirm('Transférer les {{ $admisCount }} élève(s) admis de « {{ $classroom->name }} » vers la classe sélectionnée ?')">
                            @csrf
                            <div style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap;">
                                <select name="new_classroom_id" required
                                    style="flex:1;min-width:0;padding:.45rem .625rem;border:1.5px solid #e2e8f0;border-radius:.65rem;font-size:.775rem;font-weight:600;color:#374151;background:#fff;outline:none;"
                                    onfocus="this.style.borderColor='#059669'" onblur="this.style.borderColor='#e2e8f0'">
                                    <option value="">— Classe cible —</option>
                                    @foreach($allClassrooms->where('id', '!=', $classroom->id) as $cls)
                                    <option value="{{ $cls->id }}">{{ $cls->name }}@if($cls->educationLevel) ({{ $cls->educationLevel->name }})@endif</option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                    title="Transférer les {{ $admisCount }} admis"
                                    style="flex-shrink:0;display:inline-flex;align-items:center;gap:.375rem;padding:.45rem .875rem;background:linear-gradient(135deg,#059669,#047857);border:none;border-radius:.65rem;font-size:.775rem;font-weight:700;color:#fff;cursor:pointer;white-space:nowrap;">
                                    <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7"/></svg>
                                    Transférer ({{ $admisCount }})
                                </button>
                            </div>
                        </form>
                        @elseif($admisCount === 0 && $totalDecided > 0)
                        <div style="padding:.45rem .875rem;background:#f0fdf4;border-radius:.65rem;font-size:.775rem;font-weight:600;color:#15803d;text-align:center;">
                            ✓ Bouclage effectué
                        </div>
                        @else
                        <div style="padding:.45rem .875rem;background:#f8fafc;border-radius:.65rem;font-size:.775rem;color:#94a3b8;text-align:center;">
                            Définissez les décisions d'abord
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endforeach

    @endif
</div>
@endsection
