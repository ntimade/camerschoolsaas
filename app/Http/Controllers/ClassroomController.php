<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\EducationLevel;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    protected function getOrganization()
    {
        return auth()->user()->organization;
    }

    public function index(Request $request)
    {
        $organization = $this->getOrganization();
        $classrooms = $organization->classrooms()
            ->with('educationLevel')
            ->withCount('students')
            ->get()
            ->sortBy(function ($c) {
                return ($c->educationLevel?->sort_order ?? 999) . '-' . $c->name;
            })
            ->values();

        return view('classrooms.index', compact('organization', 'classrooms'));
    }

    public function create()
    {
        $organization = $this->getOrganization();
        $educationLevels = $this->getLevelsForOrganization($organization);

        return view('classrooms.create', compact('organization', 'educationLevels'));
    }

    public function store(Request $request)
    {
        $organization = $this->getOrganization();
        $orgId = $organization->id;
        $data = $request->validate([
            'education_level_id' => ['required', "exists:education_levels,id,organization_id,{$orgId}"],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:64'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:999'],
            'academic_year' => ['nullable', 'string', 'max:32'],
        ]);

        $organization->classrooms()->create(array_merge($data, ['is_active' => true]));

        return redirect()->route('classrooms.index')->with('status', 'Salle de classe créée avec succès.');
    }

    public function show(Classroom $classroom)
    {
        $this->authorizeOrganization($classroom);
        $classroom->load(['students', 'educationLevel']);
        return view('classrooms.show', compact('classroom'));
    }

    public function edit(Classroom $classroom)
    {
        $this->authorizeOrganization($classroom);
        $organization = $this->getOrganization();
        $educationLevels = $this->getLevelsForOrganization($organization);

        return view('classrooms.edit', compact('classroom', 'educationLevels'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        $this->authorizeOrganization($classroom);
        $orgId = auth()->user()->organization_id;
        $data = $request->validate([
            'education_level_id' => ['required', "exists:education_levels,id,organization_id,{$orgId}"],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:64'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:999'],
            'academic_year' => ['nullable', 'string', 'max:32'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $classroom->update($data);
        return redirect()->route('classrooms.index')->with('status', 'Salle mise à jour.');
    }

    public function destroy(Classroom $classroom)
    {
        $this->authorizeOrganization($classroom);
        $classroom->delete();
        return redirect()->route('classrooms.index')->with('status', 'Salle supprimée.');
    }

    protected function authorizeOrganization(Classroom $classroom): void
    {
        if ($classroom->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }

    protected function getLevelsForOrganization($organization)
    {
        return $organization->educationLevels()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }
}
