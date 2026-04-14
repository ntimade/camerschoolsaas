<?php

namespace App\Http\Controllers;

use App\Models\EducationLevel;
use App\Models\FeeSetting;
use App\Models\PensionTranche;
use Illuminate\Http\Request;

class FeeSettingController extends Controller
{
    protected function orgId(): int
    {
        return auth()->user()->organization_id;
    }

    protected function authorizeSetting(FeeSetting $setting): void
    {
        if ($setting->organization_id !== $this->orgId()) {
            abort(403);
        }
    }

    public function index()
    {
        $levels = EducationLevel::where('organization_id', $this->orgId())
            ->with(['feeSettings.tranches'])
            ->orderBy('sort_order')
            ->get();

        return view('fee-settings.index', compact('levels'));
    }

    public function create()
    {
        $levels = EducationLevel::where('organization_id', $this->orgId())
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Années académiques : année courante et les 2 suivantes
        $currentYear = (int) date('Y');
        $years = [];
        for ($i = -1; $i <= 2; $i++) {
            $y = $currentYear + $i;
            $years[] = $y . '-' . ($y + 1);
        }

        return view('fee-settings.create', compact('levels', 'years'));
    }

    public function store(Request $request)
    {
        $orgId = $this->orgId();

        $data = $request->validate([
            'education_level_id'      => ['required', 'integer'],
            'academic_year'           => ['required', 'string', 'regex:/^\d{4}-\d{4}$/'],
            'inscription_fee'         => ['required', 'numeric', 'min:0'],
            'pension_total'           => ['required', 'numeric', 'min:0'],
            'pension_tranches_count'  => ['required', 'integer', 'min:1', 'max:12'],
            'tranches'                => ['required', 'array'],
            'tranches.*.label'        => ['required', 'string', 'max:100'],
            'tranches.*.percentage'   => ['required', 'numeric', 'min:0.01', 'max:100'],
            'tranches.*.due_date'     => ['nullable', 'date'],
        ]);

        // Vérifier que le niveau appartient à l'organisation
        $level = EducationLevel::where('id', $data['education_level_id'])
            ->where('organization_id', $orgId)
            ->firstOrFail();

        // Vérifier l'unicité (niveau + année)
        $exists = FeeSetting::where('organization_id', $orgId)
            ->where('education_level_id', $level->id)
            ->where('academic_year', $data['academic_year'])
            ->exists();
        if ($exists) {
            return back()->withInput()
                ->withErrors(['academic_year' => 'Un paramétrage existe déjà pour ce niveau et cette année.']);
        }

        // Vérifier que la somme des % = 100
        $sumPct = collect($data['tranches'])->sum('percentage');
        if (abs($sumPct - 100) > 0.01) {
            return back()->withInput()
                ->withErrors(['tranches' => 'La somme des pourcentages doit être égale à 100% (actuellement ' . $sumPct . '%).']);
        }

        $setting = FeeSetting::create([
            'organization_id'        => $orgId,
            'education_level_id'     => $level->id,
            'academic_year'          => $data['academic_year'],
            'inscription_fee'        => $data['inscription_fee'],
            'pension_total'          => $data['pension_total'],
            'pension_tranches_count' => $data['pension_tranches_count'],
            'is_active'              => true,
        ]);

        foreach ($data['tranches'] as $i => $t) {
            PensionTranche::create([
                'fee_setting_id' => $setting->id,
                'tranche_number' => $i + 1,
                'label'          => $t['label'],
                'percentage'     => $t['percentage'],
                'due_date'       => $t['due_date'] ?? null,
            ]);
        }

        return redirect()->route('fee-settings.index')
            ->with('status', "Paramétrage « {$level->name} – {$data['academic_year']} » créé avec succès.");
    }

    public function edit(FeeSetting $feeSetting)
    {
        $this->authorizeSetting($feeSetting);
        $feeSetting->load('tranches', 'educationLevel');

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

        return view('fee-settings.edit', compact('feeSetting', 'levels', 'years'));
    }

    public function update(Request $request, FeeSetting $feeSetting)
    {
        $this->authorizeSetting($feeSetting);
        $orgId = $this->orgId();

        $data = $request->validate([
            'inscription_fee'        => ['required', 'numeric', 'min:0'],
            'pension_total'          => ['required', 'numeric', 'min:0'],
            'pension_tranches_count' => ['required', 'integer', 'min:1', 'max:12'],
            'is_active'              => ['nullable', 'boolean'],
            'tranches'               => ['required', 'array'],
            'tranches.*.label'       => ['required', 'string', 'max:100'],
            'tranches.*.percentage'  => ['required', 'numeric', 'min:0.01', 'max:100'],
            'tranches.*.due_date'    => ['nullable', 'date'],
        ]);

        $sumPct = collect($data['tranches'])->sum('percentage');
        if (abs($sumPct - 100) > 0.01) {
            return back()->withInput()
                ->withErrors(['tranches' => 'La somme des pourcentages doit être égale à 100% (actuellement ' . $sumPct . '%).']);
        }

        $feeSetting->update([
            'inscription_fee'        => $data['inscription_fee'],
            'pension_total'          => $data['pension_total'],
            'pension_tranches_count' => $data['pension_tranches_count'],
            'is_active'              => $request->boolean('is_active'),
        ]);

        // Supprimer les anciennes tranches et recréer
        $feeSetting->tranches()->delete();
        foreach ($data['tranches'] as $i => $t) {
            PensionTranche::create([
                'fee_setting_id' => $feeSetting->id,
                'tranche_number' => $i + 1,
                'label'          => $t['label'],
                'percentage'     => $t['percentage'],
                'due_date'       => $t['due_date'] ?? null,
            ]);
        }

        return redirect()->route('fee-settings.index')
            ->with('status', 'Paramétrage mis à jour avec succès.');
    }

    public function destroy(FeeSetting $feeSetting)
    {
        $this->authorizeSetting($feeSetting);
        $name = $feeSetting->educationLevel->name . ' – ' . $feeSetting->academic_year;
        $feeSetting->delete();

        return redirect()->route('fee-settings.index')
            ->with('status', "Paramétrage « {$name} » supprimé.");
    }
}
