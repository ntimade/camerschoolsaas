<?php

namespace App\Http\Controllers;

use App\Models\EducationLevel;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    protected function getOrganization()
    {
        return auth()->user()->organization;
    }

    protected function authorizeLevel(EducationLevel $level): void
    {
        if ($level->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }

    protected function authorizeSubject(Subject $subject): void
    {
        if ($subject->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }

    public function index(EducationLevel $level)
    {
        $this->authorizeLevel($level);
        $subjects = $level->subjects()->get();

        return view('subjects.index', compact('level', 'subjects'));
    }

    public function create(EducationLevel $level)
    {
        $this->authorizeLevel($level);
        $nextOrder = $level->subjects()->max('sort_order') + 1;

        return view('subjects.create', compact('level', 'nextOrder'));
    }

    public function store(Request $request, EducationLevel $level)
    {
        $this->authorizeLevel($level);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'coefficient' => ['required', 'integer', 'min:1', 'max:20'],
            'note_max'    => ['required', 'integer', 'in:5,10,20,40,50'],
            'color'       => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'sort_order'  => ['required', 'integer', 'min:1'],
        ]);

        $level->subjects()->create([
            'organization_id' => auth()->user()->organization_id,
            'name'            => $data['name'],
            'coefficient'     => $data['coefficient'],
            'note_max'        => $data['note_max'],
            'color'           => $data['color'] ?? null,
            'sort_order'      => $data['sort_order'],
            'is_active'       => true,
        ]);

        return redirect()->route('subjects.index', $level)
            ->with('status', "Matière « {$data['name']} » ajoutée.");
    }

    public function edit(EducationLevel $level, Subject $subject)
    {
        $this->authorizeLevel($level);
        $this->authorizeSubject($subject);

        return view('subjects.edit', compact('level', 'subject'));
    }

    public function update(Request $request, EducationLevel $level, Subject $subject)
    {
        $this->authorizeLevel($level);
        $this->authorizeSubject($subject);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'coefficient' => ['required', 'integer', 'min:1', 'max:20'],
            'note_max'    => ['required', 'integer', 'in:5,10,20,40,50'],
            'color'       => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'sort_order'  => ['required', 'integer', 'min:1'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $subject->update($data);

        return redirect()->route('subjects.index', $level)
            ->with('status', "Matière « {$subject->name} » mise à jour.");
    }

    public function destroy(EducationLevel $level, Subject $subject)
    {
        $this->authorizeLevel($level);
        $this->authorizeSubject($subject);

        $name = $subject->name;
        $subject->delete();

        return redirect()->route('subjects.index', $level)
            ->with('status', "Matière « {$name} » supprimée.");
    }
}
