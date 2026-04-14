<?php

namespace App\Http\Controllers;

use App\Models\EducationLevel;
use App\Models\Sequence;
use App\Models\SequenceSetting;
use Illuminate\Http\Request;

class SequenceSettingController extends Controller
{
    protected function orgId(): int
    {
        return auth()->user()->organization_id;
    }

    protected function authorizeSetting(SequenceSetting $setting): void
    {
        if ($setting->organization_id !== $this->orgId()) {
            abort(403);
        }
    }

    /**
     * Liste tous les paramétrages de séquences (groupés par niveau).
     */
    public function index()
    {
        $levels = EducationLevel::where('organization_id', $this->orgId())
            ->with(['sequenceSettings' => function ($q) {
                $q->with(['sequences'])->orderBy('academic_year', 'desc');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('sequences.index', compact('levels'));
    }

    /**
     * Formulaire de création d'un paramétrage.
     */
    public function create()
    {
        $levels = EducationLevel::where('organization_id', $this->orgId())
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $currentYear = (int) date('Y');
        $years = [];
        for ($i = -1; $i <= 2; $i++) {
            $y = $currentYear + $i;
            $years[] = $y . '-' . ($y + 1);
        }

        return view('sequences.create', compact('levels', 'years'));
    }

    /**
     * Enregistre un nouveau paramétrage et génère automatiquement les séquences.
     */
    public function store(Request $request)
    {
        $orgId = $this->orgId();

        $data = $request->validate([
            'education_level_id' => ['required', 'integer'],
            'academic_year'      => ['required', 'string', 'regex:/^\d{4}-\d{4}$/'],
            'sequences_count'    => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        // Vérifier que le niveau appartient à l'organisation
        $level = EducationLevel::where('id', $data['education_level_id'])
            ->where('organization_id', $orgId)
            ->firstOrFail();

        // Vérifier l'unicité (niveau + année)
        $exists = SequenceSetting::where('organization_id', $orgId)
            ->where('education_level_id', $level->id)
            ->where('academic_year', $data['academic_year'])
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->withErrors(['academic_year' => 'Un paramétrage de séquences existe déjà pour ce niveau et cette année.']);
        }

        $setting = SequenceSetting::create([
            'organization_id'    => $orgId,
            'education_level_id' => $level->id,
            'academic_year'      => $data['academic_year'],
            'sequences_count'    => $data['sequences_count'],
            'is_active'          => true,
        ]);

        // Générer automatiquement les N séquences
        for ($i = 1; $i <= $data['sequences_count']; $i++) {
            Sequence::create([
                'organization_id'     => $orgId,
                'sequence_setting_id' => $setting->id,
                'sequence_number'     => $i,
                'label'               => 'Séquence ' . $i,
                'is_open'             => false,
            ]);
        }

        return redirect()->route('sequences.index')
            ->with('status', "Paramétrage « {$level->name} – {$data['academic_year']} » créé avec {$data['sequences_count']} séquences.");
    }

    /**
     * Formulaire d'édition (modifier le nombre de séquences / labels).
     */
    public function edit(SequenceSetting $sequenceSetting)
    {
        $this->authorizeSetting($sequenceSetting);
        $sequenceSetting->load(['sequences', 'educationLevel']);

        return view('sequences.edit', compact('sequenceSetting'));
    }

    /**
     * Met à jour les labels des séquences.
     */
    public function update(Request $request, SequenceSetting $sequenceSetting)
    {
        $this->authorizeSetting($sequenceSetting);

        $data = $request->validate([
            'is_active'           => ['nullable', 'boolean'],
            'sequences'           => ['required', 'array'],
            'sequences.*.id'      => ['required', 'integer'],
            'sequences.*.label'   => ['required', 'string', 'max:100'],
            'sequences.*.trimestre' => ['nullable', 'integer', 'min:0', 'max:3'],
        ]);

        foreach ($data['sequences'] as $seqData) {
            $seq = Sequence::where('id', $seqData['id'])
                ->where('sequence_setting_id', $sequenceSetting->id)
                ->first();
            if ($seq) {
                $seq->update([
                    'label'     => $seqData['label'],
                    'trimestre' => (int) ($seqData['trimestre'] ?? 0),
                ]);
            }
        }

        $sequenceSetting->update([
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('sequences.index')
            ->with('status', 'Paramétrage de séquences mis à jour.');
    }

    /**
     * Supprime un paramétrage (et ses séquences en cascade).
     */
    public function destroy(SequenceSetting $sequenceSetting)
    {
        $this->authorizeSetting($sequenceSetting);

        // Bloquer si une séquence est ouverte
        if ($sequenceSetting->sequences()->where('is_open', true)->exists()) {
            return back()->withErrors(['delete' => 'Impossible de supprimer : une séquence est actuellement ouverte.']);
        }

        $name = $sequenceSetting->educationLevel->name . ' – ' . $sequenceSetting->academic_year;
        $sequenceSetting->delete();

        return redirect()->route('sequences.index')
            ->with('status', "Paramétrage « {$name} » supprimé.");
    }
}
