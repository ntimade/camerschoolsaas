<?php

namespace App\Http\Controllers;

use App\Models\EducationLevel;
use App\Models\ExtraFeeType;
use App\Models\Organization;
use Illuminate\Http\Request;

class ExtraFeeTypeController extends Controller
{
    protected function orgId(): int
    {
        return auth()->user()->organization_id;
    }

    protected function authorizeType(ExtraFeeType $type): void
    {
        if ($type->organization_id !== $this->orgId()) {
            abort(403);
        }
    }

    public function index()
    {
        $feeTypes = ExtraFeeType::where('organization_id', $this->orgId())
            ->with('educationLevel')
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get();

        $levels = EducationLevel::where('organization_id', $this->orgId())
            ->orderBy('sort_order')->get();

        $org = Organization::findOrFail($this->orgId());

        return view('extra-fees.index', compact('feeTypes', 'levels', 'org'));
    }

    public function create()
    {
        $levels = EducationLevel::where('organization_id', $this->orgId())
            ->where('is_active', true)->orderBy('sort_order')->get();

        return view('extra-fees.create', compact('levels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label'               => ['required', 'string', 'max:150'],
            'education_level_id'  => ['nullable', 'integer', 'exists:education_levels,id'],
            'amount'              => ['required', 'numeric', 'min:0'],
            'frequency'           => ['required', 'in:annual,monthly'],
            'is_payable_in_parts' => ['nullable', 'boolean'],
            'is_active'           => ['nullable', 'boolean'],
            'is_optional'         => ['nullable', 'boolean'],
            'sort_order'          => ['nullable', 'integer', 'min:0'],
        ]);

        // Vérifier que le niveau appartient bien à l'organisation si fourni
        if (!empty($data['education_level_id'])) {
            EducationLevel::where('id', $data['education_level_id'])
                ->where('organization_id', $this->orgId())
                ->firstOrFail();
        }

        ExtraFeeType::create([
            'organization_id'     => $this->orgId(),
            'education_level_id'  => $data['education_level_id'] ?? null,
            'label'               => $data['label'],
            'amount'              => $data['amount'],
            'frequency'           => $data['frequency'],
            'is_payable_in_parts' => $request->boolean('is_payable_in_parts', true),
            'is_active'           => $request->boolean('is_active', true),
            'is_optional'         => $request->boolean('is_optional', false),
            'sort_order'          => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('extra-fees.index')
            ->with('status', "Frais « {$data['label']} » créé avec succès.");
    }

    public function edit(ExtraFeeType $extraFee)
    {
        $this->authorizeType($extraFee);

        $levels = EducationLevel::where('organization_id', $this->orgId())
            ->where('is_active', true)->orderBy('sort_order')->get();

        return view('extra-fees.edit', compact('extraFee', 'levels'));
    }

    public function update(Request $request, ExtraFeeType $extraFee)
    {
        $this->authorizeType($extraFee);

        $data = $request->validate([
            'label'               => ['required', 'string', 'max:150'],
            'education_level_id'  => ['nullable', 'integer', 'exists:education_levels,id'],
            'amount'              => ['required', 'numeric', 'min:0'],
            'frequency'           => ['required', 'in:annual,monthly'],
            'is_payable_in_parts' => ['nullable', 'boolean'],
            'is_active'           => ['nullable', 'boolean'],
            'is_optional'         => ['nullable', 'boolean'],
            'sort_order'          => ['nullable', 'integer', 'min:0'],
        ]);

        if (!empty($data['education_level_id'])) {
            EducationLevel::where('id', $data['education_level_id'])
                ->where('organization_id', $this->orgId())
                ->firstOrFail();
        }

        $extraFee->update([
            'education_level_id'  => $data['education_level_id'] ?? null,
            'label'               => $data['label'],
            'amount'              => $data['amount'],
            'frequency'           => $data['frequency'],
            'is_payable_in_parts' => $request->boolean('is_payable_in_parts'),
            'is_active'           => $request->boolean('is_active'),
            'is_optional'         => $request->boolean('is_optional'),
            'sort_order'          => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('extra-fees.index')
            ->with('status', "Frais « {$data['label']} » mis à jour.");
    }

    public function destroy(ExtraFeeType $extraFee)
    {
        $this->authorizeType($extraFee);
        $label = $extraFee->label;
        $extraFee->delete();

        return redirect()->route('extra-fees.index')
            ->with('status', "Frais « {$label} » supprimé.");
    }
}
