<?php

namespace App\Http\Controllers;

use App\Models\Sequence;
use App\Models\SequenceSetting;
use Illuminate\Http\Request;

class SequenceController extends Controller
{
    protected function orgId(): int
    {
        return auth()->user()->organization_id;
    }

    protected function authorizeSequence(Sequence $sequence): void
    {
        if ($sequence->organization_id !== $this->orgId()) {
            abort(403);
        }
    }

    /**
     * Ouvre une séquence pour la composition (ferme toutes les autres du même niveau/année).
     */
    public function open(Request $request, Sequence $sequence)
    {
        $this->authorizeSequence($sequence);

        $data = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        // Fermer toutes les autres séquences du même paramétrage
        Sequence::where('sequence_setting_id', $sequence->sequence_setting_id)
            ->where('id', '!=', $sequence->id)
            ->where('is_open', true)
            ->update([
                'is_open'   => false,
                'closed_at' => now(),
            ]);

        // Ouvrir celle-ci
        $sequence->update([
            'is_open'    => true,
            'start_date' => $data['start_date'] ?? $sequence->start_date,
            'end_date'   => $data['end_date']   ?? $sequence->end_date,
            'opened_at'  => $sequence->opened_at ?? now(),
            'closed_at'  => null,
        ]);

        return back()->with('status', "« {$sequence->label} » est maintenant ouverte pour la composition.");
    }

    /**
     * Ferme une séquence (fin de la période de composition).
     */
    public function close(Sequence $sequence)
    {
        $this->authorizeSequence($sequence);

        $sequence->update([
            'is_open'   => false,
            'closed_at' => now(),
        ]);

        return back()->with('status', "« {$sequence->label} » a été fermée.");
    }

    /**
     * Met à jour les dates d'une séquence.
     */
    public function update(Request $request, Sequence $sequence)
    {
        $this->authorizeSequence($sequence);

        $data = $request->validate([
            'label'      => ['required', 'string', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $sequence->update($data);

        return back()->with('status', "Séquence « {$sequence->label} » mise à jour.");
    }
}
