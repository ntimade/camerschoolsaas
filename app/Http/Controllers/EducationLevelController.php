<?php

namespace App\Http\Controllers;

use App\Models\EducationLevel;
use Illuminate\Http\Request;

class EducationLevelController extends Controller
{
    protected function getOrganization()
    {
        return auth()->user()->organization;
    }

    public function index()
    {
        $organization = $this->getOrganization();
        $levels = $organization->educationLevels()->withCount(['classrooms', 'subjects'])->get();

        return view('levels.index', compact('organization', 'levels'));
    }

    public function create()
    {
        $organization = $this->getOrganization();
        // Le prochain sort_order disponible
        $nextOrder = $organization->educationLevels()->max('sort_order') + 1;

        return view('levels.create', compact('organization', 'nextOrder'));
    }

    public function store(Request $request)
    {
        $organization = $this->getOrganization();

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        $organization->educationLevels()->create([
            'name'       => $data['name'],
            'sort_order' => $data['sort_order'],
            'is_active'  => true,
        ]);

        return redirect()->route('levels.index')
            ->with('status', "Niveau « {$data['name']} » créé avec succès.");
    }

    public function edit(EducationLevel $level)
    {
        $this->authorizeLevel($level);

        return view('levels.edit', compact('level'));
    }

    public function update(Request $request, EducationLevel $level)
    {
        $this->authorizeLevel($level);

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'is_active'  => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $level->update($data);

        return redirect()->route('levels.index')
            ->with('status', "Niveau « {$level->name} » mis à jour.");
    }

    public function destroy(EducationLevel $level)
    {
        $this->authorizeLevel($level);

        if ($level->classrooms()->count() > 0) {
            return back()->with('error', "Impossible de supprimer ce niveau : des salles de classe lui sont rattachées.");
        }

        $name = $level->name;
        $level->delete();

        return redirect()->route('levels.index')
            ->with('status', "Niveau « {$name} » supprimé.");
    }

    protected function authorizeLevel(EducationLevel $level): void
    {
        if ($level->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }
}
